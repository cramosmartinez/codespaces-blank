<?php
/**
 * Controlador base con funcionalidades comunes
 */
class Controller
{
    /**
     * Renderizar una vista con datos
     */
    protected function render(string $view, array $data = [], string $layout = 'main'): void
    {
        // Extraer datos para que estén disponibles en la vista
        extract($data);

        // Cargar la vista en un buffer
        ob_start();
        $viewPath = APP_PATH . '/views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "<p>Vista no encontrada: {$view}</p>";
        }
        $content = ob_get_clean();

        // Cargar layout
        $layoutPath = APP_PATH . '/views/layouts/' . $layout . '.php';
        if (file_exists($layoutPath)) {
            require $layoutPath;
        } else {
            echo $content;
        }
    }

    /**
     * Redireccionar a una URL
     */
    protected function redirect(string $url): void
    {
        header("Location: " . BASE_URL . $url);
        exit;
    }

    /**
     * Devolver respuesta JSON
     */
    protected function json(array $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Obtener dato de POST de forma segura
     */
    protected function post(string $key, $default = null)
    {
        return $_POST[$key] ?? $default;
    }

    /**
     * Obtener dato de GET de forma segura
     */
    protected function get(string $key, $default = null)
    {
        return $_GET[$key] ?? $default;
    }

    /**
     * Verificar si el usuario está logueado
     */
    protected function requireLogin(): void
    {
        if (!isset($_SESSION['usuario_id'])) {
            $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Debes iniciar sesión'];
            $this->redirect('/login');
        }
    }

    /**
     * Verificar si es admin
     */
    protected function requireAdmin(): void
    {
        if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_rol'] ?? '') !== 'admin') {
            $_SESSION['flash'] = ['type' => 'danger', 'message' => 'Acceso denegado'];
            $this->redirect('/login');
        }
    }

    /**
     * Establecer mensaje flash
     */
    protected function flash(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    /**
     * Obtener ID del usuario actual
     */
    protected function getUserId(): ?int
    {
        return isset($_SESSION['usuario_id']) ? (int) $_SESSION['usuario_id'] : null;
    }
}
