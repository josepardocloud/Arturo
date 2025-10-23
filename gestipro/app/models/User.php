<?php
class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllActiveUsers() {
        return $this->db->fetchAll("
            SELECT id, username, email, first_name, last_name, role, avatar, last_login
            FROM users 
            WHERE is_active = TRUE
            ORDER BY first_name, last_name
        ");
    }

    public function getUserById($id) {
        return $this->db->fetch("
            SELECT * FROM users 
            WHERE id = ? AND is_active = TRUE
        ", [$id]);
    }

    public function getUserByEmail($email) {
        return $this->db->fetch("
            SELECT * FROM users 
            WHERE email = ? AND is_active = TRUE
        ", [$email]);
    }

    public function createUser($userData) {
        $hashedPassword = password_hash($userData['password'], PASSWORD_BCRYPT);
        
        return $this->db->query("
            INSERT INTO users (username, email, password, first_name, last_name, role)
            VALUES (?, ?, ?, ?, ?, ?)
        ", [
            $userData['username'],
            $userData['email'],
            $hashedPassword,
            $userData['first_name'],
            $userData['last_name'],
            $userData['role']
        ]);
    }

    public function updateUser($id, $userData) {
        $fields = [];
        $params = [];

        $allowedFields = ['username', 'email', 'first_name', 'last_name', 'role', 'avatar', 'is_active'];
        
        foreach ($allowedFields as $field) {
            if (isset($userData[$field])) {
                $fields[] = "$field = ?";
                $params[] = $userData[$field];
            }
        }

        if (isset($userData['password']) && !empty($userData['password'])) {
            $fields[] = "password = ?";
            $params[] = password_hash($userData['password'], PASSWORD_BCRYPT);
        }

        $params[] = $id;

        $sql = "UPDATE users SET " . implode(', ', $fields) . ", updated_at = NOW() WHERE id = ?";
        return $this->db->query($sql, $params);
    }

    public function deactivateUser($id) {
        return $this->db->query("
            UPDATE users SET is_active = FALSE, updated_at = NOW() 
            WHERE id = ?
        ", [$id]);
    }

    public function updateLastLogin($id) {
        return $this->db->query("
            UPDATE users SET last_login = NOW() 
            WHERE id = ?
        ", [$id]);
    }

    public function getUsersByRole($role) {
        return $this->db->fetchAll("
            SELECT id, first_name, last_name, email, role
            FROM users 
            WHERE role = ? AND is_active = TRUE
            ORDER BY first_name, last_name
        ", [$role]);
    }

    public function searchUsers($searchTerm) {
        return $this->db->fetchAll("
            SELECT id, first_name, last_name, email, role, avatar
            FROM users 
            WHERE is_active = TRUE 
            AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR username LIKE ?)
            ORDER BY first_name, last_name
            LIMIT 10
        ", [
            "%$searchTerm%", "%$searchTerm%", "%$searchTerm%", "%$searchTerm%"
        ]);
    }
}
?>