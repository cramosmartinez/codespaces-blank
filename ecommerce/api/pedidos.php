<?php
/**
 * API REST - Pedidos
 * 
 * GET   /api/pedidos.php?id={id}  - Obtener pedido por ID
 * POST  /api/pedidos.php          - Crear nuevo pedido
 * 
 * Devuelve JSON
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Model.php';
require_once __DIR__ . '/../app/models/Producto.php';
require_once __DIR__ . '/../app/models/Carrito.php';
require_once __DIR__ . '/../app/models/Pedido.php';

// Headers CORS y JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    $pedidoModel = new Pedido();

    // GET - Obtener pedido
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        if (!isset($_GET['id'])) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => 'Se requiere el parámetro id',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $id = (int) $_GET['id'];
        $pedido = $pedidoModel->getDetalle($id);

        if ($pedido) {
            echo json_encode([
                'success' => true,
                'data'    => $pedido,
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error'   => 'Pedido no encontrado',
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // POST - Crear pedido
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!$input) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => 'JSON inválido',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Validar campos requeridos
        $usuarioId = (int) ($input['usuario_id'] ?? 0);
        $direccion = trim($input['direccion'] ?? '');
        $items = $input['items'] ?? [];

        if ($usuarioId <= 0 || empty($direccion) || empty($items)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => 'Campos requeridos: usuario_id, direccion, items',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        // Crear carrito temporal y agregar items
        $carritoModel = new Carrito();
        $carrito = $carritoModel->getOrCreate($usuarioId);

        // Vaciar carrito previo
        $carritoModel->vaciar($carrito['id']);

        // Agregar items del request
        foreach ($items as $item) {
            $productoId = (int) ($item['producto_id'] ?? 0);
            $cantidad = (int) ($item['cantidad'] ?? 1);

            if ($productoId > 0 && $cantidad > 0) {
                $carritoModel->agregarItem($carrito['id'], $productoId, $cantidad);
            }
        }

        // Crear pedido
        $pedidoId = $pedidoModel->crearDesdaCarrito($usuarioId, $carrito['id'], $direccion);

        if ($pedidoId) {
            $pedido = $pedidoModel->getDetalle($pedidoId);
            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Pedido creado exitosamente',
                'data'    => $pedido,
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => 'Error al crear el pedido. Verifique stock disponible.',
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // Método no permitido
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido'], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Error interno del servidor',
    ], JSON_UNESCAPED_UNICODE);
}
