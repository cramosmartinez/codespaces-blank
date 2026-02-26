<?php
/**
 * API REST - Productos
 * 
 * GET  /api/productos.php          - Listar productos
 * GET  /api/productos.php?id={id}  - Obtener producto por ID
 * 
 * Devuelve JSON
 */

// Cargar configuración
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Model.php';
require_once __DIR__ . '/../app/models/Producto.php';
require_once __DIR__ . '/../app/models/Categoria.php';

// Headers CORS y JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Solo GET permitido
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Método no permitido'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $productoModel = new Producto();

    // Si se pide un producto específico
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $producto = $productoModel->getById($id);

        if ($producto) {
            // Obtener categorías del producto
            $categorias = $productoModel->getCategorias($id);
            $producto['categorias'] = $categorias;

            echo json_encode([
                'success' => true,
                'data'    => $producto,
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error'   => 'Producto no encontrado',
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // Listar productos con paginación
    $page = (int) ($_GET['page'] ?? 1);
    $perPage = (int) ($_GET['per_page'] ?? 12);
    $categoriaId = $_GET['categoria'] ?? null;
    $busqueda = $_GET['q'] ?? null;

    if ($busqueda) {
        $resultado = $productoModel->buscar($busqueda, $page, $perPage);
    } elseif ($categoriaId) {
        $resultado = $productoModel->getPorCategoria((int) $categoriaId, $page, $perPage);
    } else {
        $resultado = $productoModel->getActivos($page, $perPage);
    }

    echo json_encode([
        'success'    => true,
        'data'       => $resultado['data'],
        'pagination' => [
            'total'      => $resultado['total'],
            'page'       => $resultado['page'],
            'per_page'   => $resultado['perPage'],
            'total_pages'=> $resultado['totalPages'],
        ],
    ], JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error'   => 'Error interno del servidor',
    ], JSON_UNESCAPED_UNICODE);
}
