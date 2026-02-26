<?php
/**
 * Ecommerce PHP - Punto de entrada principal (Front Controller)
 * 
 * Todas las peticiones pasan por aquí.
 * Uso: php -S localhost:8000 -t public
 */

// Iniciar sesión
session_name('ecommerce_session');
session_start();

// Cargar configuración
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/mock_data.php';

// Cargar modelos
require_once APP_PATH . '/models/Model.php';
require_once APP_PATH . '/models/Usuario.php';
require_once APP_PATH . '/models/Producto.php';
require_once APP_PATH . '/models/Categoria.php';
require_once APP_PATH . '/models/Carrito.php';
require_once APP_PATH . '/models/Pedido.php';

// Cargar controladores
require_once APP_PATH . '/controllers/Controller.php';
require_once APP_PATH . '/controllers/ProductoController.php';
require_once APP_PATH . '/controllers/AuthController.php';
require_once APP_PATH . '/controllers/CarritoController.php';
require_once APP_PATH . '/controllers/PedidoController.php';
require_once APP_PATH . '/controllers/AdminController.php';

// =============================================
// Router Simple
// =============================================

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Servir archivos estáticos (CSS, JS, imágenes) en servidor built-in de PHP
if (preg_match('/\.(css|js|svg|png|jpg|jpeg|gif|webp|ico)$/', $uri)) {
    return false;
}

// Redirigir API requests a sus archivos
if (strpos($uri, '/api/') === 0) {
    $apiFile = __DIR__ . '/../api/' . basename($uri);
    if (file_exists($apiFile)) {
        require $apiFile;
        exit;
    }
    // API con rutas amigables
    if (preg_match('#^/api/productos/?(\d+)?$#', $uri, $matches)) {
        if (isset($matches[1])) {
            $_GET['id'] = $matches[1];
        }
        require __DIR__ . '/../api/productos.php';
        exit;
    }
    if (preg_match('#^/api/pedidos/?(\d+)?$#', $uri, $matches)) {
        if (isset($matches[1])) {
            $_GET['id'] = $matches[1];
        }
        require __DIR__ . '/../api/pedidos.php';
        exit;
    }
    if (preg_match('#^/api/clientes/?(\d+)?$#', $uri, $matches)) {
        if (isset($matches[1])) {
            $_GET['id'] = $matches[1];
        }
        require __DIR__ . '/../api/clientes.php';
        exit;
    }
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Endpoint no encontrado']);
    exit;
}

// =============================================
// Rutas de la aplicación
// =============================================

// Página principal -> redirigir a productos
if ($uri === '/' || $uri === '') {
    header('Location: ' . BASE_URL . '/productos');
    exit;
}

// --- PRODUCTOS (Tienda) ---
if ($uri === '/productos' && $method === 'GET') {
    (new ProductoController())->index();
    exit;
}

if (preg_match('#^/producto/(\d+)$#', $uri, $matches) && $method === 'GET') {
    (new ProductoController())->ver((int) $matches[1]);
    exit;
}

// --- AUTENTICACIÓN ---
if ($uri === '/login' && $method === 'GET') {
    (new AuthController())->loginForm();
    exit;
}

if ($uri === '/login' && $method === 'POST') {
    (new AuthController())->login();
    exit;
}

if ($uri === '/registro' && $method === 'GET') {
    (new AuthController())->registroForm();
    exit;
}

if ($uri === '/registro' && $method === 'POST') {
    (new AuthController())->registro();
    exit;
}

if ($uri === '/logout') {
    (new AuthController())->logout();
    exit;
}

if ($uri === '/perfil' && $method === 'GET') {
    (new AuthController())->perfil();
    exit;
}

if ($uri === '/perfil' && $method === 'POST') {
    (new AuthController())->actualizarPerfil();
    exit;
}

// --- CARRITO ---
if ($uri === '/carrito' && $method === 'GET') {
    (new CarritoController())->index();
    exit;
}

if ($uri === '/carrito/agregar' && $method === 'POST') {
    (new CarritoController())->agregar();
    exit;
}

if ($uri === '/carrito/actualizar' && $method === 'POST') {
    (new CarritoController())->actualizar();
    exit;
}

if ($uri === '/carrito/eliminar' && $method === 'POST') {
    (new CarritoController())->eliminar();
    exit;
}

// --- PEDIDOS ---
if ($uri === '/checkout' && $method === 'GET') {
    (new PedidoController())->checkout();
    exit;
}

if ($uri === '/pedido/crear' && $method === 'POST') {
    (new PedidoController())->crear();
    exit;
}

if ($uri === '/pedidos' && $method === 'GET') {
    (new PedidoController())->historial();
    exit;
}

if (preg_match('#^/pedido/(\d+)$#', $uri, $matches) && $method === 'GET') {
    (new PedidoController())->ver((int) $matches[1]);
    exit;
}

// --- ADMIN ---
if ($uri === '/admin/dashboard' && $method === 'GET') {
    (new AdminController())->dashboard();
    exit;
}

// Admin - Productos
if ($uri === '/admin/productos' && $method === 'GET') {
    (new AdminController())->productos();
    exit;
}

if ($uri === '/admin/producto/crear' && $method === 'GET') {
    (new AdminController())->productoCrear();
    exit;
}

if ($uri === '/admin/producto/guardar' && $method === 'POST') {
    (new AdminController())->productoGuardar();
    exit;
}

if (preg_match('#^/admin/producto/editar/(\d+)$#', $uri, $matches) && $method === 'GET') {
    (new AdminController())->productoEditar((int) $matches[1]);
    exit;
}

if (preg_match('#^/admin/producto/actualizar/(\d+)$#', $uri, $matches) && $method === 'POST') {
    (new AdminController())->productoActualizar((int) $matches[1]);
    exit;
}

if (preg_match('#^/admin/producto/eliminar/(\d+)$#', $uri, $matches) && $method === 'POST') {
    (new AdminController())->productoEliminar((int) $matches[1]);
    exit;
}

// Admin - Categorías
if ($uri === '/admin/categorias' && $method === 'GET') {
    (new AdminController())->categorias();
    exit;
}

if ($uri === '/admin/categoria/guardar' && $method === 'POST') {
    (new AdminController())->categoriaGuardar();
    exit;
}

if (preg_match('#^/admin/categoria/eliminar/(\d+)$#', $uri, $matches) && $method === 'POST') {
    (new AdminController())->categoriaEliminar((int) $matches[1]);
    exit;
}

// Admin - Pedidos
if ($uri === '/admin/pedidos' && $method === 'GET') {
    (new AdminController())->pedidos();
    exit;
}

if (preg_match('#^/admin/pedido/estado/(\d+)$#', $uri, $matches) && $method === 'POST') {
    (new AdminController())->pedidoEstado((int) $matches[1]);
    exit;
}

// =============================================
// 404 - Página no encontrada
// =============================================
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Página no encontrada</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>
    <div class="container" style="text-align: center; padding: 4rem 1rem;">
        <h1 style="font-size: 4rem; color: var(--gray-dark);">404</h1>
        <h2>Página no encontrada</h2>
        <p style="color: var(--gray-dark); margin-bottom: 1.5rem;">La página que buscas no existe.</p>
        <a href="<?= BASE_URL ?>/productos" class="btn btn-primary">Ir a la tienda</a>
    </div>
</body>
</html>
