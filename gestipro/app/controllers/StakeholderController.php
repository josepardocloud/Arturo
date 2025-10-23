<?php
class StakeholderController {
    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = new Database();
        $this->auth->requireAuth();
    }

    public function index() {
        $project_id = $_GET['project'] ?? null;

        // Obtener proyectos disponibles
        $projects = $this->db->fetchAll("
            SELECT p.* 
            FROM projects p
            LEFT JOIN project_teams pt ON p.id = pt.project_id
            WHERE (p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR ? IN ('admin', 'project_manager'))
            GROUP BY p.id
            ORDER BY p.name
        ", [$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_role']]);

        // Obtener stakeholders
        $where_conditions = [];
        $params = [];

        if ($project_id) {
            $where_conditions[] = "s.project_id = ?";
            $params[] = $project_id;
        }

        $where_sql = $where_conditions ? "WHERE " . implode(" AND ", $where_conditions) : "";

        $stakeholders = $this->db->fetchAll("
            SELECT s.*, p.name as project_name, u.first_name as created_by_first, u.last_name as created_by_last
            FROM stakeholders s
            JOIN projects p ON s.project_id = p.id
            LEFT JOIN users u ON s.created_by = u.id
            $where_sql
            ORDER BY s.power_level DESC, s.interest_level DESC
        ", $params);

        // Estadísticas de stakeholders
        $stakeholder_stats = $this->db->fetch("
            SELECT 
                COUNT(*) as total_stakeholders,
                COUNT(CASE WHEN power_level >= 4 THEN 1 END) as high_power,
                COUNT(CASE WHEN interest_level >= 4 THEN 1 END) as high_interest,
                COUNT(CASE WHEN role = 'sponsor' THEN 1 END) as sponsors,
                COUNT(CASE WHEN role = 'client' THEN 1 END) as clients
            FROM stakeholders s
            $where_sql
        ", $params);

        $page_title = 'Gestión de Stakeholders';
        $page_actions = [
            ['url' => '/gestipro/stakeholders/create?project=' . $project_id, 'text' => 'Nuevo Stakeholder', 'icon' => 'fas fa-plus', 'type' => 'success']
        ];
        
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/stakeholders/index.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function create() {
        $this->auth->requireRole('admin|project_manager|product_owner');

        $project_id = $_GET['project'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $stakeholderData = [
                'project_id' => filter_var($_POST['project_id'], FILTER_VALIDATE_INT),
                'name' => filter_var($_POST['name'], FILTER_SANITIZE_STRING),
                'email' => filter_var($_POST['email'], FILTER_SANITIZE_EMAIL),
                'phone' => filter_var($_POST['phone'], FILTER_SANITIZE_STRING),
                'role' => filter_var($_POST['role'], FILTER_SANITIZE_STRING),
                'power_level' => filter_var($_POST['power_level'], FILTER_VALIDATE_INT),
                'interest_level' => filter_var($_POST['interest_level'], FILTER_VALIDATE_INT),
                'communication_frequency' => filter_var($_POST['communication_frequency'], FILTER_SANITIZE_STRING),
                'notes' => filter_var($_POST['notes'], FILTER_SANITIZE_STRING),
                'created_by' => $_SESSION['user_id']
            ];

            try {
                $this->db->query("
                    INSERT INTO stakeholders (project_id, name, email, phone, role, power_level, interest_level, communication_frequency, notes, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ", array_values($stakeholderData));

                $stakeholderId = $this->db->lastInsertId();
                header('Location: /gestipro/stakeholders?created=' . $stakeholderId . '&project=' . $stakeholderData['project_id']);
                exit;
            } catch (Exception $e) {
                $error = "Error al crear el stakeholder: " . $e->getMessage();
            }
        }

        // Obtener proyectos disponibles
        $projects = $this->db->fetchAll("
            SELECT p.* 
            FROM projects p
            LEFT JOIN project_teams pt ON p.id = pt.project_id
            WHERE p.status IN ('active', 'planning')
            AND (p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR ? IN ('admin', 'project_manager'))
            GROUP BY p.id
            ORDER BY p.name
        ", [$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_role']]);

        $page_title = 'Registrar Nuevo Stakeholder';
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/stakeholders/create.php';
        include APP_PATH . '/views/layouts/footer.php';
    }
}
?>