<?php
// Script de instalación automática
if (file_exists('../config/env.php')) {
    die('El sistema ya está instalado.');
}

// Verificar requisitos
$requirements = [
    'PHP 7.4+' => version_compare(PHP_VERSION, '7.4.0', '>='),
    'PDO Extension' => extension_loaded('pdo'),
    'PDO MySQL' => extension_loaded('pdo_mysql'),
    'JSON Extension' => extension_loaded('json'),
    'MBString Extension' => extension_loaded('mbstring'),
    'GD Extension' => extension_loaded('gd'),
    'Config Directory Writable' => is_writable('../config'),
    'Uploads Directory Writable' => is_writable('../public/assets/uploads')
];

if (in_array(false, $requirements, true)) {
    die('No se cumplen todos los requisitos del sistema.');
}

// Procesar instalación
if ($_POST) {
    $db_host = $_POST['db_host'] ?? 'localhost';
    $db_name = $_POST['db_name'] ?? 'gestipro';
    $db_user = $_POST['db_user'] ?? 'root';
    $db_pass = $_POST['db_pass'] ?? '';
    
    $admin_email = $_POST['admin_email'] ?? '';
    $admin_password = $_POST['admin_password'] ?? '';

    try {
        // Crear archivo de configuración
        $env_content = "<?php\n";
        $env_content .= "define('DB_HOST', '$db_host');\n";
        $env_content .= "define('DB_NAME', '$db_name');\n";
        $env_content .= "define('DB_USER', '$db_user');\n";
        $env_content .= "define('DB_PASS', '$db_pass');\n";
        $env_content .= "define('DEVELOPMENT', true);\n";
        $env_content .= "define('APP_NAME', 'GESTIPRO');\n";
        $env_content .= "define('APP_VERSION', '1.0.0');\n";
        $env_content .= "define('APP_URL', 'http://' . \$_SERVER['HTTP_HOST'] . dirname(dirname(\$_SERVER['PHP_SELF'])));\n";
        $env_content .= "define('JWT_SECRET', '" . bin2hex(random_bytes(32)) . "');\n";
        $env_content .= "define('BCRYPT_COST', 12);\n";
        $env_content .= "define('UPLOAD_MAX_SIZE', 10485760);\n";
        
        file_put_contents('../config/env.php', $env_content);

        // Conectar y crear base de datos
        $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$db_name`");

        // Ejecutar script SQL
        $sql_script = file_get_contents('../sql/database.sql');
        $pdo->exec($sql_script);

        // Crear usuario administrador
        $hashed_password = password_hash($admin_password, PASSWORD_BCRYPT);
        $stmt = $pdo->prepare("
            INSERT INTO users (username, email, password, first_name, last_name, role, is_active) 
            VALUES (?, ?, ?, ?, ?, 'admin', TRUE)
        ");
        $stmt->execute(['admin', $admin_email, $hashed_password, 'Admin', 'Sistema']);

        // Ejecutar datos de ejemplo
        $sample_data = file_get_contents('../sql/sample_data.sql');
        $pdo->exec($sample_data);

        // Crear archivo .htaccess en public
        $htaccess_content = "RewriteEngine On\n\n";
        $htaccess_content .= "RewriteCond %{REQUEST_FILENAME} !-f\n";
        $htaccess_content .= "RewriteCond %{REQUEST_FILENAME} !-d\n";
        $htaccess_content .= "RewriteRule ^(.*)$ ../index.php [QSA,L]\n";
        
        file_put_contents('../public/.htaccess', $htaccess_content);

        echo json_encode(['success' => true, 'message' => 'Instalación completada exitosamente']);
    } catch (Exception $e) {
        // Limpiar en caso de error
        if (file_exists('../config/env.php')) {
            unlink('../config/env.php');
        }
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}
?>