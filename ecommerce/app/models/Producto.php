<?php
/**
 * Modelo de Producto
 */
class Producto extends Model
{
    protected string $table = 'productos';

    /**
     * Helper: paginar un array mock
     */
    private function mockPaginate(array $items, int $page, int $perPage): array
    {
        $total = count($items);
        $offset = ($page - 1) * $perPage;
        return [
            'data'       => array_slice($items, $offset, $perPage),
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    /**
     * Obtener productos activos con paginación
     */
    public function getActivos(int $page = 1, int $perPage = 12): array
    {
        if ($this->isMock()) {
            $productos = array_filter(MockData::productos(), fn($p) => $p['activo']);
            return $this->mockPaginate(array_values($productos), $page, $perPage);
        }
        return $this->paginate($page, $perPage, 'activo = true');
    }

    /**
     * Buscar productos por nombre o descripción
     */
    public function buscar(string $query, int $page = 1, int $perPage = 12): array
    {
        if ($this->isMock()) {
            $q = strtolower($query);
            $productos = array_filter(MockData::productos(), function ($p) use ($q) {
                return $p['activo'] && (
                    strpos(strtolower($p['nombre']), $q) !== false ||
                    strpos(strtolower($p['descripcion']), $q) !== false
                );
            });
            return $this->mockPaginate(array_values($productos), $page, $perPage);
        }

        $offset = ($page - 1) * $perPage;
        $searchTerm = '%' . strtolower($query) . '%';

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM productos 
             WHERE activo = true AND (LOWER(nombre) LIKE :q1 OR LOWER(descripcion) LIKE :q2)"
        );
        $countStmt->execute(['q1' => $searchTerm, 'q2' => $searchTerm]);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT * FROM productos 
             WHERE activo = true AND (LOWER(nombre) LIKE :q1 OR LOWER(descripcion) LIKE :q2)
             ORDER BY id DESC LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':q1', $searchTerm);
        $stmt->bindValue(':q2', $searchTerm);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'       => $stmt->fetchAll(),
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => ceil($total / $perPage),
        ];
    }

    /**
     * Obtener un producto por ID
     */
    public function getById(int $id): ?array
    {
        if ($this->isMock()) {
            foreach (MockData::productos() as $p) {
                if ($p['id'] === $id) return $p;
            }
            return null;
        }
        return parent::getById($id);
    }

    /**
     * Obtener productos por categoría
     */
    public function getPorCategoria(int $categoriaId, int $page = 1, int $perPage = 12): array
    {
        if ($this->isMock()) {
            $map = MockData::productoCategorias();
            $ids = [];
            foreach ($map as $prodId => $cats) {
                if (in_array($categoriaId, $cats)) $ids[] = $prodId;
            }
            $productos = array_filter(MockData::productos(), fn($p) => in_array($p['id'], $ids) && $p['activo']);
            return $this->mockPaginate(array_values($productos), $page, $perPage);
        }

        $offset = ($page - 1) * $perPage;

        $countStmt = $this->db->prepare(
            "SELECT COUNT(*) FROM productos p
             INNER JOIN producto_categoria pc ON p.id = pc.producto_id
             WHERE p.activo = true AND pc.categoria_id = :cat_id"
        );
        $countStmt->execute(['cat_id' => $categoriaId]);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT p.* FROM productos p
             INNER JOIN producto_categoria pc ON p.id = pc.producto_id
             WHERE p.activo = true AND pc.categoria_id = :cat_id
             ORDER BY p.id DESC LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':cat_id', $categoriaId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'data'       => $stmt->fetchAll(),
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => ceil($total / $perPage),
        ];
    }

    /**
     * Crear producto
     */
    public function crear(array $data): ?int
    {
        if ($this->isMock()) return 99;

        $stmt = $this->db->prepare(
            "INSERT INTO productos (nombre, descripcion, precio, stock, imagen, activo)
             VALUES (:nombre, :descripcion, :precio, :stock, :imagen, :activo)
             RETURNING id"
        );
        $stmt->execute([
            'nombre'      => htmlspecialchars($data['nombre']),
            'descripcion' => htmlspecialchars($data['descripcion'] ?? ''),
            'precio'      => (float) $data['precio'],
            'stock'       => (int) $data['stock'],
            'imagen'      => $data['imagen'] ?? 'default.jpg',
            'activo'      => isset($data['activo']) ? (bool) $data['activo'] : true,
        ]);

        $result = $stmt->fetch();
        return $result ? (int) $result['id'] : null;
    }

    /**
     * Actualizar producto
     */
    public function actualizar(int $id, array $data): bool
    {
        if ($this->isMock()) return true;

        $stmt = $this->db->prepare(
            "UPDATE productos SET nombre = :nombre, descripcion = :descripcion, 
             precio = :precio, stock = :stock, imagen = :imagen, activo = :activo
             WHERE id = :id"
        );
        return $stmt->execute([
            'id'          => $id,
            'nombre'      => htmlspecialchars($data['nombre']),
            'descripcion' => htmlspecialchars($data['descripcion'] ?? ''),
            'precio'      => (float) $data['precio'],
            'stock'       => (int) $data['stock'],
            'imagen'      => $data['imagen'] ?? 'default.jpg',
            'activo'      => isset($data['activo']) ? (bool) $data['activo'] : true,
        ]);
    }

    /**
     * Reducir stock al confirmar pedido
     */
    public function reducirStock(int $productoId, int $cantidad): bool
    {
        if ($this->isMock()) return true;

        $stmt = $this->db->prepare(
            "UPDATE productos SET stock = stock - :cantidad 
             WHERE id = :id AND stock >= :cantidad"
        );
        $stmt->execute(['id' => $productoId, 'cantidad' => $cantidad]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Obtener categorías de un producto
     */
    public function getCategorias(int $productoId): array
    {
        if ($this->isMock()) {
            $map = MockData::productoCategorias();
            $catIds = $map[$productoId] ?? [];
            return array_filter(MockData::categorias(), fn($c) => in_array($c['id'], $catIds));
        }

        $stmt = $this->db->prepare(
            "SELECT c.* FROM categorias c
             INNER JOIN producto_categoria pc ON c.id = pc.categoria_id
             WHERE pc.producto_id = :producto_id"
        );
        $stmt->execute(['producto_id' => $productoId]);
        return $stmt->fetchAll();
    }

    /**
     * Asignar categorías a un producto
     */
    public function asignarCategorias(int $productoId, array $categoriaIds): void
    {
        if ($this->isMock()) return;

        $stmt = $this->db->prepare("DELETE FROM producto_categoria WHERE producto_id = :pid");
        $stmt->execute(['pid' => $productoId]);

        $stmt = $this->db->prepare(
            "INSERT INTO producto_categoria (producto_id, categoria_id) VALUES (:pid, :cid)"
        );
        foreach ($categoriaIds as $catId) {
            $stmt->execute(['pid' => $productoId, 'cid' => (int) $catId]);
        }
    }

    /**
     * Contar total de productos
     */
    public function count(string $where = ''): int
    {
        if ($this->isMock()) {
            if (strpos($where, 'activo') !== false) {
                return count(array_filter(MockData::productos(), fn($p) => $p['activo']));
            }
            return count(MockData::productos());
        }
        return parent::count($where);
    }

    /**
     * Obtener todos los productos
     */
    public function getAll(string $orderBy = 'id', string $direction = 'ASC'): array
    {
        if ($this->isMock()) {
            return MockData::productos();
        }
        return parent::getAll($orderBy, $direction);
    }
}
