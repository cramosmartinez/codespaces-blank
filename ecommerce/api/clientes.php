<?php
/**
 * API REST - Clientes
 * 
 * GET  /api/clientes.php?id={id}  - Obtener info de un cliente
 * POST /api/clientes.php          - Registrar nuevo cliente
 * 
 * Devuelve JSON
 */

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/models/Model.php';
require_once __DIR__ . '/../app/models/Usuario.php';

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
    $usuarioModel = new Usuario();

    // GET - Obtener información del cliente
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
        $usuario = $usuarioModel->getById($id);

        if ($usuario) {
            // No exponer el hash de contraseña
            unset($usuario['password']);
            echo json_encode([
                'success' => true,
                'data'    => $usuario,
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'error'   => 'Cliente no encontrado',
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    // POST - Registrar nuevo cliente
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

        $nombre = trim($input['nombre'] ?? '');
        $email = trim($input['email'] ?? '');
        $password = $input['password'] ?? '';

        // Validaciones
        if (empty($nombre) || empty($email) || empty($password)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => 'Campos requeridos: nombre, email, password',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => 'Email no válido',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if (strlen($password) < 6) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'error'   => 'La contraseña debe tener al menos 6 caracteres',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $id = $usuarioModel->crear($nombre, $email, $password);

        if ($id) {
            $usuario = $usuarioModel->getById($id);
            unset($usuario['password']);

            http_response_code(201);
            echo json_encode([
                'success' => true,
                'message' => 'Cliente registrado exitosamente',
                'data'    => $usuario,
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(409);
            echo json_encode([
                'success' => false,
                'error'   => 'El email ya está registrado',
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
