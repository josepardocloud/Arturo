<?php
class SprintController {
    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = new Database();
        $this->auth->requireAuth();
    }

    public function index() {
        $user = $this->auth->getUser();
        
        // Obtener sprints según el rol
        if ($this->auth->hasRole('admin')) {
            $sprints = $this->db->fetchAll("
                SELECT s.*, p.name as project_name,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.sprint_id = s.id) as total_stories,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.sprint_id = s.id AND us.status = 'done') as completed_stories
                FROM sprints s
                JOIN projects p ON s.project_id = p.id
                ORDER BY s.start_date DESC
            ");
        } else {
            $sprints = $this->db->fetchAll("
                SELECT s.*, p.name as project_name,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.sprint_id = s.id) as total_stories,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.sprint_id = s.id AND us.status = 'done') as completed_stories
                FROM sprints s
                JOIN projects p ON s.project_id = p.id
                LEFT JOIN project_teams pt ON p.id = pt.project_id
                WHERE p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR s.created_by = ?
                GROUP BY s.id
                ORDER BY s.start_date DESC
            ", [$user['id'], $user['id'], $user['id'], $user['id']]);
        }

        $page_title = 'Gestión de Sprints';
        $page_actions = [
            ['url' => '/gestipro/sprints/create', 'text' => 'Nuevo Sprint', 'icon' => 'fas fa-plus', 'type' => 'success']
        ];
        
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/sprints/index.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function create() {
        $this->auth->requireRole('admin|scrum_master|product_owner');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $sprintData = [
                'project_id' => filter_var($_POST['project_id'], FILTER_VALIDATE_INT),
                'name' => filter_var($_POST['name'], FILTER_SANITIZE_STRING),
                'goal' => filter_var($_POST['goal'], FILTER_SANITIZE_STRING),
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'created_by' => $_SESSION['user_id']
            ];

            // Validar que no se solapen las fechas
            $overlapping = $this->db->fetch("
                SELECT COUNT(*) as count FROM sprints 
                WHERE project_id = ? AND status != 'cancelled'
                AND ((start_date BETWEEN ? AND ?) OR (end_date BETWEEN ? AND ?))
            ", [
                $sprintData['project_id'],
                $sprintData['start_date'], $sprintData['end_date'],
                $sprintData['start_date'], $sprintData['end_date']
            ]);

            if ($overlapping['count'] > 0) {
                $error = "El sprint se solapa con otro sprint existente";
            } else {
                try {
                    $this->db->query(
                        "INSERT INTO sprints (project_id, name, goal, start_date, end_date, created_by) 
                         VALUES (?, ?, ?, ?, ?, ?)",
                        array_values($sprintData)
                    );

                    $sprintId = $this->db->lastInsertId();
                    header('Location: /gestipro/sprints/view/' . $sprintId . '?created=1');
                    exit;
                } catch (Exception $e) {
                    $error = "Error al crear el sprint: " . $e->getMessage();
                }
            }
        }

        // Obtener proyectos disponibles
        $projects = $this->db->fetchAll("
            SELECT p.* 
            FROM projects p
            LEFT JOIN project_teams pt ON p.id = pt.project_id
            WHERE p.status = 'active'
            AND (p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR ? IN ('admin', 'project_manager'))
            GROUP BY p.id
            ORDER BY p.name
        ", [$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_role']]);

        $page_title = 'Crear Nuevo Sprint';
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/sprints/create.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function view($id) {
        $sprint = $this->db->fetch("
            SELECT s.*, p.name as project_name, p.id as project_id,
                   u.first_name as created_by_first, u.last_name as created_by_last
            FROM sprints s
            JOIN projects p ON s.project_id = p.id
            LEFT JOIN users u ON s.created_by = u.id
            WHERE s.id = ?
        ", [$id]);

        if (!$sprint) {
            http_response_code(404);
            include APP_PATH . '/views/errors/404.php';
            return;
        }

        // Obtener user stories del sprint
        $user_stories = $this->db->fetchAll("
            SELECT us.*, u.first_name, u.last_name,
                   (SELECT COUNT(*) FROM comments c WHERE c.user_story_id = us.id) as comment_count
            FROM user_stories us
            LEFT JOIN users u ON us.assigned_to = u.id
            WHERE us.sprint_id = ?
            ORDER BY us.priority DESC, us.created_at ASC
        ", [$id]);

        // Obtener daily scrums
        $daily_scrums = $this->db->fetchAll("
            SELECT ds.*, u.first_name, u.last_name
            FROM daily_scrums ds
            JOIN users u ON ds.user_id = u.id
            WHERE ds.sprint_id = ?
            ORDER BY ds.date DESC, ds.created_at DESC
        ", [$id]);

        // Calcular métricas
        $metrics = $this->db->fetch("
            SELECT 
                COUNT(*) as total_stories,
                COUNT(CASE WHEN status = 'done' THEN 1 END) as completed_stories,
                COALESCE(SUM(story_points), 0) as total_points,
                COALESCE(SUM(CASE WHEN status = 'done' THEN story_points ELSE 0 END), 0) as completed_points,
                COALESCE(AVG(CASE WHEN status = 'done' THEN story_points ELSE NULL END), 0) as avg_points_completed
            FROM user_stories 
            WHERE sprint_id = ?
        ", [$id]);

        $page_title = 'Sprint: ' . $sprint['name'];
        $page_actions = [
            ['url' => '/gestipro/sprints/board/' . $id, 'text' => 'Tablero Kanban', 'icon' => 'fas fa-columns', 'type' => 'info'],
            ['url' => '/gestipro/backlog?project=' . $sprint['project_id'] . '&sprint=' . $id, 'text' => 'Agregar Stories', 'icon' => 'fas fa-plus', 'type' => 'primary']
        ];

        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/sprints/view.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function board($id) {
        $sprint = $this->db->fetch("
            SELECT s.*, p.name as project_name 
            FROM sprints s 
            JOIN projects p ON s.project_id = p.id 
            WHERE s.id = ?
        ", [$id]);

        if (!$sprint) {
            http_response_code(404);
            include APP_PATH . '/views/errors/404.php';
            return;
        }

        // Obtener user stories agrupadas por estado
        $user_stories = [];
        $statuses = ['backlog', 'todo', 'in_progress', 'review', 'done'];
        
        foreach ($statuses as $status) {
            $user_stories[$status] = $this->db->fetchAll("
                SELECT us.*, u.first_name, u.last_name
                FROM user_stories us
                LEFT JOIN users u ON us.assigned_to = u.id
                WHERE us.sprint_id = ? AND us.status = ?
                ORDER BY us.priority DESC, us.created_at ASC
            ", [$id, $status]);
        }

        $page_title = 'Tablero Sprint: ' . $sprint['name'];
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/sprints/board.php';
        include APP_PATH . '/views/layouts/footer.php';
    }
}
?>