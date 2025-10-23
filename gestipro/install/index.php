<?php
session_start();

// Verificar si ya está instalado
if (file_exists('../config/env.php')) {
    die('El sistema ya está instalado. Elimine el directorio install para continuar.');
}

$step = $_GET['step'] ?? 1;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step == 1) {
        // Validar requisitos del servidor
        $requirements = [
            'PHP 7.4+' => version_compare(PHP_VERSION, '7.4.0', '>='),
            'PDO Extension' => extension_loaded('pdo'),
            'PDO MySQL' => extension_loaded('pdo_mysql'),
            'JSON Extension' => extension_loaded('json'),
            'MBString Extension' => extension_loaded('mbstring'),
            'FileInfo Extension' => extension_loaded('fileinfo'),
            'GD Extension' => extension_loaded('gd'),
        ];

        if (!in_array(false, $requirements, true)) {
            header('Location: ?step=2');
            exit;
        } else {
            $errors[] = 'No se cumplen todos los requisitos del sistema';
        }
    } elseif ($step == 2) {
        // Validar configuración de base de datos
        $db_host = $_POST['db_host'] ?? 'localhost';
        $db_name = $_POST['db_name'] ?? 'gestipro';
        $db_user = $_POST['db_user'] ?? 'root';
        $db_pass = $_POST['db_pass'] ?? '';

        try {
            $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Crear base de datos si no existe
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            $_SESSION['db_config'] = [
                'host' => $db_host,
                'name' => $db_name,
                'user' => $db_user,
                'pass' => $db_pass
            ];

            header('Location: ?step=3');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Error de conexión a la base de datos: ' . $e->getMessage();
        }
    } elseif ($step == 3) {
        // Crear archivo de configuración y ejecutar SQL
        $db_config = $_SESSION['db_config'];
        $admin_email = $_POST['admin_email'] ?? '';
        $admin_password = $_POST['admin_password'] ?? '';

        if (empty($admin_email) || empty($admin_password)) {
            $errors[] = 'El email y contraseña de administrador son requeridos';
        } else {
            try {
                // Crear archivo de configuración
                $env_content = "<?php\n";
                $env_content .= "define('DB_HOST', '{$db_config['host']}');\n";
                $env_content .= "define('DB_NAME', '{$db_config['name']}');\n";
                $env_content .= "define('DB_USER', '{$db_config['user']}');\n";
                $env_content .= "define('DB_PASS', '{$db_config['pass']}');\n";
                $env_content .= "define('DEVELOPMENT', true);\n";
                
                file_put_contents('../config/env.php', $env_content);

                // Ejecutar script SQL
                $sql_script = file_get_contents('../sql/database.sql');
                $pdo = new PDO(
                    "mysql:host={$db_config['host']};dbname={$db_config['name']}",
                    $db_config['user'],
                    $db_config['pass']
                );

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

                header('Location: ?step=4');
                exit;
            } catch (Exception $e) {
                $errors[] = 'Error durante la instalación: ' . $e->getMessage();
                // Eliminar archivo de configuración en caso de error
                if (file_exists('../config/env.php')) {
                    unlink('../config/env.php');
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalación - GESTIPRO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .installation-container {
            max-width: 800px;
            margin: 2rem auto;
            padding: 2rem;
        }
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3rem;
        }
        .step {
            text-align: center;
            flex: 1;
        }
        .step-number {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dee2e6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 0.5rem;
        }
        .step.active .step-number {
            background: #0d6efd;
            color: white;
        }
        .step.completed .step-number {
            background: #198754;
            color: white;
        }
    </style>
</head>
<body>
    <div class="installation-container">
        <div class="text-center mb-4">
            <h1>Instalación de GESTIPRO</h1>
            <p class="text-muted">Sistema de Gestión de Proyectos Ágiles</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="step-indicator">
            <div class="step <?php echo $step >= 1 ? 'completed' : ($step == 1 ? 'active' : ''); ?>">
                <div class="step-number">1</div>
                <div>Requisitos</div>
            </div>
            <div class="step <?php echo $step >= 2 ? 'completed' : ($step == 2 ? 'active' : ''); ?>">
                <div class="step-number">2</div>
                <div>Base de Datos</div>
            </div>
            <div class="step <?php echo $step >= 3 ? 'completed' : ($step == 3 ? 'active' : ''); ?>">
                <div class="step-number">3</div>
                <div>Configuración</div>
            </div>
            <div class="step <?php echo $step >= 4 ? 'completed' : ($step == 4 ? 'active' : ''); ?>">
                <div class="step-number">4</div>
                <div>Completado</div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <?php if ($step == 1): ?>
                    <h4>Verificación de Requisitos</h4>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Requisito</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $requirements = [
                                'PHP 7.4+' => version_compare(PHP_VERSION, '7.4.0', '>='),
                                'PDO Extension' => extension_loaded('pdo'),
                                'PDO MySQL' => extension_loaded('pdo_mysql'),
                                'JSON Extension' => extension_loaded('json'),
                                'MBString Extension' => extension_loaded('mbstring'),
                                'FileInfo Extension' => extension_loaded('fileinfo'),
                                'GD Extension' => extension_loaded('gd'),
                                'Directorio config/' => is_writable('../config'),
                                'Directorio public/assets/uploads/' => is_writable('../public/assets/uploads'),
                            ];
                            
                            foreach ($requirements as $req => $status):
                            ?>
                            <tr>
                                <td><?php echo $req; ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $status ? 'success' : 'danger'; ?>">
                                        <?php echo $status ? 'OK' : 'Fallo'; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <form method="POST">
                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Continuar</button>
                        </div>
                    </form>

                <?php elseif ($step == 2): ?>
                    <h4>Configuración de Base de Datos</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="db_host" class="form-label">Servidor</label>
                            <input type="text" class="form-control" id="db_host" name="db_host" value="localhost" required>
                        </div>
                        <div class="mb-3">
                            <label for="db_name" class="form-label">Base de Datos</label>
                            <input type="text" class="form-control" id="db_name" name="db_name" value="gestipro" required>
                        </div>
                        <div class="mb-3">
                            <label for="db_user" class="form-label">Usuario</label>
                            <input type="text" class="form-control" id="db_user" name="db_user" value="root" required>
                        </div>
                        <div class="mb-3">
                            <label for="db_pass" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="db_pass" name="db_pass">
                        </div>
                        <div class="text-end">
                            <a href="?step=1" class="btn btn-secondary">Atrás</a>
                            <button type="submit" class="btn btn-primary">Continuar</button>
                        </div>
                    </form>

                <?php elseif ($step == 3): ?>
                    <h4>Configuración del Administrador</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="admin_email" class="form-label">Email del Administrador</label>
                            <input type="email" class="form-control" id="admin_email" name="admin_email" required>
                        </div>
                        <div class="mb-3">
                            <label for="admin_password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="admin_password" name="admin_password" required>
                        </div>
                        <div class="text-end">
                            <a href="?step=2" class="btn btn-secondary">Atrás</a>
                            <button type="submit" class="btn btn-primary">Instalar</button>
                        </div>
                    </form>

                <?php elseif ($step == 4): ?>
                    <div class="text-center">
                        <div class="mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                        </div>
                        <h4>¡Instalación Completada!</h4>
                        <p class="text-muted">El sistema GESTIPRO ha sido instalado exitosamente.</p>
                        
                        <div class="alert alert-info">
                            <strong>Importante:</strong> Por seguridad, elimine el directorio <code>install</code>
                        </div>
                        
                        <div class="mt-4">
                            <a href="/gestipro/login" class="btn btn-primary btn-lg">Ir al Sistema</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>