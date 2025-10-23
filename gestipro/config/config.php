<?php
// Configuración de la aplicación
define('APP_NAME', 'GESTIPRO');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/gestipro');
define('UPLOAD_PATH', ROOT_PATH . '/public/assets/uploads/');

// Configuración de seguridad
define('JWT_SECRET', 'your-secret-key-here');
define('BCRYPT_COST', 12);

// Configuración de sesión
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // Cambiar a 1 en producción con HTTPS
ini_set('session.use_strict_mode', 1);

// Configuración de errores
if (defined('DEVELOPMENT') && DEVELOPMENT) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Zona horaria
date_default_timezone_set('America/Mexico_City');
?>