<?php
class AuthController {
    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = new Database();
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];

            if ($this->auth->login($email, $password)) {
                header('Location: /gestipro/dashboard');
                exit;
            } else {
                $error = "Credenciales inválidas";
                include APP_PATH . '/views/auth/login.php';
            }
        } else {
            include APP_PATH . '/views/auth/login.php';
        }
    }

    public function logout() {
        $this->auth->logout();
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userData = [
                'username' => filter_var($_POST['username'], FILTER_SANITIZE_STRING),
                'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                'password' => $_POST['password'],
                'first_name' => filter_var($_POST['first_name'], FILTER_SANITIZE_STRING),
                'last_name' => filter_var($_POST['last_name'], FILTER_SANITIZE_STRING),
                'role' => filter_var($_POST['role'], FILTER_SANITIZE_STRING)
            ];

            $result = $this->auth->register($userData);
            
            if ($result['success']) {
                header('Location: /gestipro/login?registered=1');
                exit;
            } else {
                $error = $result['message'];
                include APP_PATH . '/views/auth/register.php';
            }
        } else {
            include APP_PATH . '/views/auth/register.php';
        }
    }
}
?>