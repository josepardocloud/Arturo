<?php
// Configuración de entorno - Este archivo se genera automáticamente durante la instalación

// Base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestipro');
define('DB_USER', 'root');
define('DB_PASS', '');

// Entorno
define('DEVELOPMENT', true);

// Configuración de la aplicación
define('APP_NAME', 'GESTIPRO');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/gestipro');

// Seguridad
define('JWT_SECRET', 'gestipro-secret-key-change-in-production');
define('BCRYPT_COST', 12);

// Uploads
define('UPLOAD_MAX_SIZE', 10 * 1024 * 1024); // 10MB
define('ALLOWED_FILE_TYPES', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif']);

// Notificaciones
define('NOTIFICATION_POLLING_INTERVAL', 30000); // 30 segundos
?>