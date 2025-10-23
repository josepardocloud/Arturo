<?php
class ImpedimentController {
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

        // Obtener impedimentos
        $where_conditions = [];
        $params = [];

        if ($project_id) {
            $where_conditions[] = "i.project_id = ?";
            $params[] = $project_id;
        }

        $where_sql = $where_conditions ? "WHERE " . implode(" AND ", $where_conditions) : "";

        $impediments = $this->db->fetchAll("
            SELECT i.*, p.name as project_name, s.name as sprint_name, 
                   us.title as user_story_title, u.first_name, u.last_name,
                   ua.first_name as assigned_first, ua.last_name as assigned_last
            FROM impediments i
            JOIN projects p ON i.project_id = p.id
            LEFT JOIN sprints s ON i.sprint_id = s.id
            LEFT JOIN user_stories us ON i.user_story_id = us.id
            LEFT JOIN users u ON i.created_by = u.id
            LEFT JOIN users ua ON i.assigned_to = ua.id
            $where_sql
            ORDER BY i.impact_level DESC, i.created_at DESC
        ", $params);

        // Estadísticas de impedimentos
        $impediment_stats = $this->db->fetch("
            SELECT 
                COUNT(*) as total_impediments,
                COUNT(CASE WHEN status = 'open' THEN 1 END) as open_impediments,
                COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as in_progress_impediments,
                COUNT(CASE WHEN status IN ('resolved', 'closed') THEN 1 END) as resolved_impediments,
                COUNT(CASE WHEN impact_level = 'critical' THEN 1 END) as critical_impediments,
                COUNT(CASE WHEN assigned_to IS NULL THEN 1 END) as unassigned_impediments
            FROM impediments i
            $where_sql
        ", $params);

        $page_title = 'Gestión de Impedimentos';
        $page_actions = [
            ['url' => '/gestipro/impediments/create?project=' . $project_id, 'text' => 'Nuevo Impedimento', 'icon' => 'fas fa-plus', 'type' => 'success']
        ];
        
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/impediments/index.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function create() {
        $this->auth->requireRole('admin|scrum_master|developer|tester');

        $project_id = $_GET['project'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $impedimentData = [
                'project_id' => filter_var($_POST['project_id'], FILTER_VALIDATE_INT),
                'sprint_id' => !empty($_POST['sprint_id']) ? filter_var($_POST['sprint_id'], FILTER_VALIDATE_INT) : null,
                'user_story_id' => !empty($_POST['user_story_id']) ? filter_var($_POST['user_story_id'], FILTER_VALIDATE_INT) : null,
                'title' => filter_var($_POST['title'], FILTER_SANITIZE_STRING),
                'description' => filter_var($_POST['description'], FILTER_SANITIZE_STRING),
                'impact_level' => filter_var($_POST['impact_level'], FILTER_SANITIZE_STRING),
                'assigned_to' => !empty($_POST['assigned_to']) ? filter_var($_POST['assigned_to'], FILTER_VALIDATE_INT) : null,
                'created_by' => $_SESSION['user_id']
            ];

            try {
                $this->db->query("
                    INSERT INTO impediments (project_id, sprint_id, user_story_id, title, description, impact_level, assigned_to, created_by) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ", array_values($impedimentData));

                $impedimentId = $this->db->lastInsertId();
                
                // Crear notificación si es un impedimento crítico
                if ($impedimentData['impact_level'] === 'critical') {
                    $this->createImpedimentNotification($impedimentId);
                }

                header('Location: /gestipro/impediments?created=' . $impedimentId . '&project=' . $impedimentData['project_id']);
                exit;
            } catch (Exception $e) {
                $error = "Error al crear el impedimento: " . $e->getMessage();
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

        // Obtener sprints del proyecto seleccionado
        $sprints = [];
        if ($project_id) {
            $sprints = $this->db->fetchAll("
                SELECT * FROM sprints 
                WHERE project_id = ? AND status IN ('active', 'planning')
                ORDER BY start_date DESC
            ", [$project_id]);
        }

        // Obtener user stories del proyecto seleccionado
        $user_stories = [];
        if ($project_id) {
            $user_stories = $this->db->fetchAll("
                SELECT id, title FROM user_stories 
                WHERE project_id = ? AND status IN ('todo', 'in_progress')
                ORDER BY title
            ", [$project_id]);
        }

        // Obtener usuarios para asignación
        $users = $this->db->fetchAll("
            SELECT u.id, u.first_name, u.last_name, u.role
            FROM users u
            WHERE u.is_active = TRUE 
            AND u.role IN ('scrum_master', 'developer', 'tester', 'project_manager')
            ORDER BY u.first_name, u.last_name
        ");

        $page_title = 'Registrar Nuevo Impedimento';
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/impediments/create.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    private function createImpedimentNotification($impedimentId) {
        $impediment = $this->db->fetch("
            SELECT i.title, p.name as project_name 
            FROM impediments i 
            JOIN projects p ON i.project_id = p.id 
            WHERE i.id = ?
        ", [$impedimentId]);

        if ($impediment) {
            // Notificar a scrum masters y project managers
            $recipients = $this->db->fetchAll("
                SELECT id FROM users 
                WHERE role IN ('scrum_master', 'project_manager', 'admin') AND is_active = TRUE
            ");

            foreach ($recipients as $recipient) {
                $this->db->query("
                    INSERT INTO notifications (user_id, title, message, type, related_entity_type, related_entity_id)
                    VALUES (?, 'Impedimento Crítico Reportado', ?, 'impediment', 'impediment', ?)
                ", [
                    $recipient['id'],
                    "Se ha reportado un impedimento crítico en el proyecto '{$impediment['project_name']}': {$impediment['title']}",
                    $impedimentId
                ]);
            }
        }
    }
}
?>