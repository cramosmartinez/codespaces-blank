<?php
/**
 * Modelo de Carrito de Compras
 */
class Carrito extends Model
{
    protected string $table = 'carrito';

    /**
     * Obtener o crear carrito para un usuario
     */
    public function getOrCreate(int $usuarioId): array
    {
        if ($this->isMock()) {
            return ['id' => 1, 'usuario_id' => $usuarioId];
        }

        $stmt = $this->db->prepare(
            "SELECT * FROM carrito WHERE usuario_id = :uid ORDER BY id DESC LIMIT 1"
        );
        $stmt->execute(['uid' => $usuarioId]);
        $carrito = $stmt->fetch();

        if (!$carrito) {
            $stmt = $this->db->prepare(
                "INSERT INTO carrito (usuario_id) VALUES (:uid) RETURNING *"
            );
            $stmt->execute(['uid' => $usuarioId]);
            $carrito = $stmt->fetch();
        }

        return $carrito;
    }

    /**
     * Agregar producto al carrito
     */
    public function agregarItem(int $carritoId, int $productoId, int $cantidad = 1): bool
    {
        if ($this->isMock()) {
            // En mock, guardamos en sesión
            if (!isset($_SESSION['mock_carrito'])) {
                $_SESSION['mock_carrito'] = MockData::carritoItems();
            }
            // Buscar producto
            $encontrado = false;
            foreach ($_SESSION['mock_carrito'] as &$item) {
                if ($item['producto_id'] == $productoId) {
                    $item['cantidad'] += $cantidad;
                    $item['subtotal'] = $item['cantidad'] * $item['precio'];
                    $encontrado = true;
                    break;
                }
            }
            if (!$encontrado) {
                $producto = (new Producto())->getById($productoId);
                if ($producto) {
                    $_SESSION['mock_carrito'][] = [
                        'id' => count($_SESSION['mock_carrito']) + 1,
                        'carrito_id' => $carritoId,
                        'producto_id' => $productoId,
                        'cantidad' => $cantidad,
                        'nombre' => $producto['nombre'],
                        'precio' => $producto['precio'],
                        'imagen' => $producto['imagen'],
                        'stock' => $producto['stock'],
                        'subtotal' => $cantidad * $producto['precio'],
                    ];
                }
            }
            return true;
        }

        $stmt = $this->db->prepare(
            "SELECT * FROM carrito_items WHERE carrito_id = :cid AND producto_id = :pid"
        );
        $stmt->execute(['cid' => $carritoId, 'pid' => $productoId]);
        $existing = $stmt->fetch();

        if ($existing) {
            $stmt = $this->db->prepare(
                "UPDATE carrito_items SET cantidad = cantidad + :cant 
                 WHERE carrito_id = :cid AND producto_id = :pid"
            );
            return $stmt->execute([
                'cant' => $cantidad,
                'cid'  => $carritoId,
                'pid'  => $productoId,
            ]);
        }

        $stmt = $this->db->prepare(
            "INSERT INTO carrito_items (carrito_id, producto_id, cantidad) 
             VALUES (:cid, :pid, :cant)"
        );
        return $stmt->execute([
            'cid'  => $carritoId,
            'pid'  => $productoId,
            'cant' => $cantidad,
        ]);
    }

    /**
     * Actualizar cantidad de un item
     */
    public function actualizarCantidad(int $carritoId, int $productoId, int $cantidad): bool
    {
        if ($this->isMock()) {
            if ($cantidad <= 0) return $this->eliminarItem($carritoId, $productoId);
            if (!isset($_SESSION['mock_carrito'])) $_SESSION['mock_carrito'] = MockData::carritoItems();
            foreach ($_SESSION['mock_carrito'] as &$item) {
                if ($item['producto_id'] == $productoId) {
                    $item['cantidad'] = $cantidad;
                    $item['subtotal'] = $cantidad * $item['precio'];
                    break;
                }
            }
            return true;
        }

        if ($cantidad <= 0) {
            return $this->eliminarItem($carritoId, $productoId);
        }

        $stmt = $this->db->prepare(
            "UPDATE carrito_items SET cantidad = :cant 
             WHERE carrito_id = :cid AND producto_id = :pid"
        );
        return $stmt->execute([
            'cant' => $cantidad,
            'cid'  => $carritoId,
            'pid'  => $productoId,
        ]);
    }

    /**
     * Eliminar item del carrito
     */
    public function eliminarItem(int $carritoId, int $productoId): bool
    {
        if ($this->isMock()) {
            if (!isset($_SESSION['mock_carrito'])) $_SESSION['mock_carrito'] = MockData::carritoItems();
            $_SESSION['mock_carrito'] = array_values(array_filter(
                $_SESSION['mock_carrito'],
                fn($item) => $item['producto_id'] != $productoId
            ));
            return true;
        }

        $stmt = $this->db->prepare(
            "DELETE FROM carrito_items WHERE carrito_id = :cid AND producto_id = :pid"
        );
        return $stmt->execute(['cid' => $carritoId, 'pid' => $productoId]);
    }

    /**
     * Obtener items del carrito con información del producto
     */
    public function getItems(int $carritoId): array
    {
        if ($this->isMock()) {
            if (!isset($_SESSION['mock_carrito'])) {
                $_SESSION['mock_carrito'] = MockData::carritoItems();
            }
            return $_SESSION['mock_carrito'];
        }

        $stmt = $this->db->prepare(
            "SELECT ci.*, p.nombre, p.precio, p.imagen, p.stock,
                    (ci.cantidad * p.precio) AS subtotal
             FROM carrito_items ci
             INNER JOIN productos p ON ci.producto_id = p.id
             WHERE ci.carrito_id = :cid
             ORDER BY ci.id ASC"
        );
        $stmt->execute(['cid' => $carritoId]);
        return $stmt->fetchAll();
    }

    /**
     * Obtener total del carrito
     */
    public function getTotal(int $carritoId): float
    {
        if ($this->isMock()) {
            $items = $this->getItems($carritoId);
            return array_sum(array_column($items, 'subtotal'));
        }

        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(ci.cantidad * p.precio), 0) AS total
             FROM carrito_items ci
             INNER JOIN productos p ON ci.producto_id = p.id
             WHERE ci.carrito_id = :cid"
        );
        $stmt->execute(['cid' => $carritoId]);
        return (float) $stmt->fetchColumn();
    }

    /**
     * Contar items en el carrito
     */
    public function contarItems(int $carritoId): int
    {
        if ($this->isMock()) {
            $items = $this->getItems($carritoId);
            return (int) array_sum(array_column($items, 'cantidad'));
        }

        $stmt = $this->db->prepare(
            "SELECT COALESCE(SUM(cantidad), 0) FROM carrito_items WHERE carrito_id = :cid"
        );
        $stmt->execute(['cid' => $carritoId]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Vaciar carrito
     */
    public function vaciar(int $carritoId): bool
    {
        if ($this->isMock()) {
            $_SESSION['mock_carrito'] = [];
            return true;
        }

        $stmt = $this->db->prepare("DELETE FROM carrito_items WHERE carrito_id = :cid");
        return $stmt->execute(['cid' => $carritoId]);
    }
}
