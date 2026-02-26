<?php
/**
 * Modelo de Pedido
 */
class Pedido extends Model
{
    protected string $table = 'pedidos';

    /**
     * Crear pedido desde el carrito
     */
    public function crearDesdaCarrito(int $usuarioId, int $carritoId, string $direccion = ''): ?int
    {
        if ($this->isMock()) {
            $carritoModel = new Carrito();
            $carritoModel->vaciar($carritoId);
            return 99;
        }

        $carritoModel = new Carrito();
        $items = $carritoModel->getItems($carritoId);

        if (empty($items)) {
            return null;
        }

        try {
            $this->db->beginTransaction();

            $total = 0;
            foreach ($items as $item) {
                $total += $item['cantidad'] * $item['precio'];
            }

            $stmt = $this->db->prepare(
                "INSERT INTO pedidos (usuario_id, total, estado, direccion)
                 VALUES (:uid, :total, 'pendiente', :direccion) RETURNING id"
            );
            $stmt->execute([
                'uid'       => $usuarioId,
                'total'     => $total,
                'direccion' => htmlspecialchars($direccion),
            ]);
            $pedidoId = (int) $stmt->fetch()['id'];

            $productoModel = new Producto();
            $stmtItem = $this->db->prepare(
                "INSERT INTO pedido_items (pedido_id, producto_id, cantidad, precio)
                 VALUES (:pid, :prod_id, :cant, :precio)"
            );

            foreach ($items as $item) {
                $stmtItem->execute([
                    'pid'     => $pedidoId,
                    'prod_id' => $item['producto_id'],
                    'cant'    => $item['cantidad'],
                    'precio'  => $item['precio'],
                ]);

                if (!$productoModel->reducirStock($item['producto_id'], $item['cantidad'])) {
                    throw new Exception("Stock insuficiente para: " . $item['nombre']);
                }
            }

            $carritoModel->vaciar($carritoId);

            $this->db->commit();
            return $pedidoId;

        } catch (Exception $e) {
            $this->db->rollBack();
            return null;
        }
    }

    /**
     * Obtener pedidos de un usuario
     */
    public function getPorUsuario(int $usuarioId): array
    {
        if ($this->isMock()) {
            return array_filter(MockData::pedidos(), fn($p) => $p['usuario_id'] === $usuarioId);
        }

        $stmt = $this->db->prepare(
            "SELECT * FROM pedidos WHERE usuario_id = :uid ORDER BY fecha DESC"
        );
        $stmt->execute(['uid' => $usuarioId]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener pedido por ID
     */
    public function getById(int $id): ?array
    {
        if ($this->isMock()) {
            foreach (MockData::pedidos() as $p) {
                if ($p['id'] === $id) return $p;
            }
            return null;
        }
        return parent::getById($id);
    }

    /**
     * Obtener detalle de un pedido con sus items
     */
    public function getDetalle(int $pedidoId): ?array
    {
        if ($this->isMock()) {
            $pedido = $this->getById($pedidoId);
            if (!$pedido) return null;
            $allItems = MockData::pedidoItems();
            $pedido['items'] = $allItems[$pedidoId] ?? [];
            return $pedido;
        }

        $pedido = $this->getById($pedidoId);
        if (!$pedido) {
            return null;
        }

        $stmt = $this->db->prepare(
            "SELECT pi.*, p.nombre, p.imagen 
             FROM pedido_items pi
             INNER JOIN productos p ON pi.producto_id = p.id
             WHERE pi.pedido_id = :pid
             ORDER BY pi.id ASC"
        );
        $stmt->execute(['pid' => $pedidoId]);
        $pedido['items'] = $stmt->fetchAll();

        return $pedido;
    }

    /**
     * Actualizar estado del pedido
     */
    public function actualizarEstado(int $pedidoId, string $estado): bool
    {
        if ($this->isMock()) return true;

        $estadosValidos = ['pendiente', 'procesando', 'enviado', 'entregado', 'cancelado'];
        if (!in_array($estado, $estadosValidos)) {
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE pedidos SET estado = :estado WHERE id = :id"
        );
        return $stmt->execute(['id' => $pedidoId, 'estado' => $estado]);
    }

    /**
     * Obtener todos los pedidos (admin)
     */
    public function getTodos(int $page = 1, int $perPage = 20): array
    {
        if ($this->isMock()) {
            $pedidos = MockData::pedidos();
            $total = count($pedidos);
            $offset = ($page - 1) * $perPage;
            return [
                'data'       => array_slice($pedidos, $offset, $perPage),
                'total'      => $total,
                'page'       => $page,
                'perPage'    => $perPage,
                'totalPages' => max(1, (int) ceil($total / $perPage)),
            ];
        }

        $offset = ($page - 1) * $perPage;

        $countStmt = $this->db->query("SELECT COUNT(*) FROM pedidos");
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare(
            "SELECT p.*, u.nombre AS usuario_nombre, u.email AS usuario_email
             FROM pedidos p
             LEFT JOIN usuarios u ON p.usuario_id = u.id
             ORDER BY p.fecha DESC
             LIMIT :limit OFFSET :offset"
        );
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
     * Estadísticas para el dashboard admin
     */
    public function getEstadisticas(): array
    {
        if ($this->isMock()) {
            $pedidos = MockData::pedidos();
            $totalVentas = 0;
            $pendientes = 0;
            foreach ($pedidos as $p) {
                if ($p['estado'] !== 'cancelado') $totalVentas += $p['total'];
                if ($p['estado'] === 'pendiente') $pendientes++;
            }
            return [
                'total_ventas' => $totalVentas,
                'total_pedidos' => count($pedidos),
                'pedidos_pendientes' => $pendientes,
                'total_usuarios' => count(array_filter(MockData::usuarios(), fn($u) => $u['rol'] === 'cliente')),
                'total_productos' => count(MockData::productos()),
            ];
        }

        $stats = [];

        $stmt = $this->db->query("SELECT COALESCE(SUM(total), 0) FROM pedidos WHERE estado != 'cancelado'");
        $stats['total_ventas'] = (float) $stmt->fetchColumn();

        $stmt = $this->db->query("SELECT COUNT(*) FROM pedidos");
        $stats['total_pedidos'] = (int) $stmt->fetchColumn();

        $stmt = $this->db->query("SELECT COUNT(*) FROM pedidos WHERE estado = 'pendiente'");
        $stats['pedidos_pendientes'] = (int) $stmt->fetchColumn();

        $stmt = $this->db->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'cliente'");
        $stats['total_usuarios'] = (int) $stmt->fetchColumn();

        $stmt = $this->db->query("SELECT COUNT(*) FROM productos WHERE activo = true");
        $stats['total_productos'] = (int) $stmt->fetchColumn();

        return $stats;
    }
}
