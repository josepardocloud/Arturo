<?php
class Auth {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function login($email, $password) {
        $user = $this->db->fetch(
            "SELECT * FROM users WHERE email = ? AND is_active = TRUE",
            [$email]
        );

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            
            // Actualizar último acceso
            $this->db->query(
                "UPDATE users SET last_login = NOW() WHERE id = ?",
                [$user['id']]
            );

            return true;
        }

        return false;
    }

    public function logout() {
        session_destroy();
        header('Location: /gestipro/login');
        exit;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function getUser() {
        if ($this->isLoggedIn()) {
            return $this->db->fetch(
                "SELECT * FROM users WHERE id = ?",
                [$_SESSION['user_id']]
            );
        }
        return null;
    }

    public function hasRole($role) {
        if ($this->isLoggedIn()) {
            $user = $this->getUser();
            return $user && $user['role'] === $role;
        }
        return false;
    }

    public function requireAuth() {
        if (!$this->isLoggedIn()) {
            header('Location: /gestipro/login');
            exit;
        }
    }

    public function requireRole($role) {
        $this->requireAuth();
        if (!$this->hasRole($role)) {
            http_response_code(403);
            include APP_PATH . '/views/errors/403.php';
            exit;
        }
    }

    public function register($userData) {
        // Validar que el email no exista
        $existingUser = $this->db->fetch(
            "SELECT id FROM users WHERE email = ?",
            [$userData['email']]
        );

        if ($existingUser) {
            return ['success' => false, 'message' => 'El email ya está registrado'];
        }

        // Hash de contraseña
        $hashedPassword = password_hash($userData['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);

        // Insertar usuario
        $result = $this->db->query(
            "INSERT INTO users (username, email, password, first_name, last_name, role) 
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $userData['username'],
                $userData['email'],
                $hashedPassword,
                $userData['first_name'],
                $userData['last_name'],
                $userData['role']
            ]
        );

        if ($result) {
            return ['success' => true, 'message' => 'Usuario registrado exitosamente'];
        }

        return ['success' => false, 'message' => 'Error al registrar usuario'];
    }
}
?>