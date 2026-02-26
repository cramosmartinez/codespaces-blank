<?php
/**
 * Modelo de Categoría
 */
class Categoria extends Model
{
    protected string $table = 'categorias';

    /**
     * Obtener categorías activas
     */
    public function getActivas(): array
    {
        if ($this->isMock()) {
            return array_filter(MockData::categorias(), fn($c) => $c['activo']);
        }

        $stmt = $this->db->query(
            "SELECT * FROM categorias WHERE activo = true ORDER BY nombre ASC"
        );
        return $stmt->fetchAll();
    }

    /**
     * Obtener todas las categorías
     */
    public function getAll(string $orderBy = 'id', string $direction = 'ASC'): array
    {
        if ($this->isMock()) {
            return MockData::categorias();
        }
        return parent::getAll($orderBy, $direction);
    }

    /**
     * Obtener categoría por ID
     */
    public function getById(int $id): ?array
    {
        if ($this->isMock()) {
            foreach (MockData::categorias() as $c) {
                if ($c['id'] === $id) return $c;
            }
            return null;
        }
        return parent::getById($id);
    }

    /**
     * Crear categoría
     */
    public function crear(string $nombre, string $descripcion = ''): ?int
    {
        if ($this->isMock()) return 99;

        $stmt = $this->db->prepare(
            "INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion) RETURNING id"
        );
        $stmt->execute([
            'nombre'      => htmlspecialchars($nombre),
            'descripcion' => htmlspecialchars($descripcion),
        ]);
        $result = $stmt->fetch();
        return $result ? (int) $result['id'] : null;
    }

    /**
     * Actualizar categoría
     */
    public function actualizar(int $id, string $nombre, string $descripcion = '', bool $activo = true): bool
    {
        if ($this->isMock()) return true;

        $stmt = $this->db->prepare(
            "UPDATE categorias SET nombre = :nombre, descripcion = :descripcion, activo = :activo WHERE id = :id"
        );
        return $stmt->execute([
            'id'          => $id,
            'nombre'      => htmlspecialchars($nombre),
            'descripcion' => htmlspecialchars($descripcion),
            'activo'      => $activo,
        ]);
    }

    /**
     * Contar productos en una categoría
     */
    public function contarProductos(int $categoriaId): int
    {
        if ($this->isMock()) {
            $map = MockData::productoCategorias();
            $count = 0;
            foreach ($map as $prodId => $cats) {
                if (in_array($categoriaId, $cats)) $count++;
            }
            return $count;
        }

        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM producto_categoria WHERE categoria_id = :cid"
        );
        $stmt->execute(['cid' => $categoriaId]);
        return (int) $stmt->fetchColumn();
    }
}
