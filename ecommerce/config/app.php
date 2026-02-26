<?php
/**
 * Configuración general de la aplicación
 */

// Zona horaria
date_default_timezone_set('America/Mexico_City');

// Modo debug (cambiar a false en producción)
define('DEBUG_MODE', true);

// URL base - vacío para que use rutas relativas al dominio.
// Funciona con localhost y con el proxy de GitHub Codespaces.
define('BASE_URL', '');

// Rutas del proyecto
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// Configuración de sesión
define('SESSION_NAME', 'ecommerce_session');
define('SESSION_LIFETIME', 3600); // 1 hora

// Configuración de la tienda
define('STORE_NAME', 'Mi Ecommerce');
define('STORE_EMAIL', 'info@ecommerce.com');
define('ITEMS_PER_PAGE', 12);

// Manejo de errores
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}
