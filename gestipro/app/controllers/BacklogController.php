<?php
class BacklogController {
    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = new Database();
        $this->auth->requireAuth();
    }

    public function index() {
        $project_id = $_GET['project'] ?? null;
        $sprint_id = $_GET['sprint'] ?? null;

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

        // Obtener user stories
        $where_conditions = [];
        $params = [];

        if ($project_id) {
            $where_conditions[] = "us.project_id = ?";
            $params[] = $project_id;
        }

        if ($sprint_id) {
            $where_conditions[] = "us.sprint_id = ?";
            $params[] = $sprint_id;
        } else {
            $where_conditions[] = "(us.sprint_id IS NULL OR us.sprint_id = '')";
        }

        $where_sql = $where_conditions ? "WHERE " . implode(" AND ", $where_conditions) : "";

        $user_stories = $this->db->fetchAll("
            SELECT us.*, p.name as project_name, s.name as sprint_name,
                   u.first_name, u.last_name, e.name as epic_name,
                   (SELECT COUNT(*) FROM comments c WHERE c.user_story_id = us.id) as comment_count
            FROM user_stories us
            LEFT JOIN projects p ON us.project_id = p.id
            LEFT JOIN sprints s ON us.sprint_id = s.id
            LEFT JOIN users u ON us.assigned_to = u.id
            LEFT JOIN epics e ON us.epic_id = e.id
            $where_sql
            ORDER BY us.priority DESC, us.created_at ASC
        ", $params);

        $page_title = 'Product Backlog';
        $page_actions = [
            ['url' => '/gestipro/backlog/create?project=' . $project_id, 'text' => 'Nueva User Story', 'icon' => 'fas fa-plus', 'type' => 'success'],
            ['url' => '/gestipro/backlog?view=kanban&project=' . $project_id, 'text' => 'Vista Kanban', 'icon' => 'fas fa-columns', 'type' => 'info']
        ];
        
        include APP_PATH . '/views/layouts/header.php';
        
        if (isset($_GET['view']) && $_GET['view'] === 'kanban') {
            include APP_PATH . '/views/backlog/kanban.php';
        } else {
            include APP_PATH . '/views/backlog/index.php';
        }
        
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function create() {
        $this->auth->requireRole('admin|product_owner|scrum_master');

        $project_id = $_GET['project'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $storyData = [
                'project_id' => filter_var($_POST['project_id'], FILTER_VALIDATE_INT),
                'epic_id' => !empty($_POST['epic_id']) ? filter_var($_POST['epic_id'], FILTER_VALIDATE_INT) : null,
                'title' => filter_var($_POST['title'], FILTER_SANITIZE_STRING),
                'description' => filter_var($_POST['description'], FILTER_SANITIZE_STRING),
                'acceptance_criteria' => filter_var($_POST['acceptance_criteria'], FILTER_SANITIZE_STRING),
                'story_points' => !empty($_POST['story_points']) ? filter_var($_POST['story_points'], FILTER_VALIDATE_INT) : null,
                'priority' => filter_var($_POST['priority'], FILTER_SANITIZE_STRING),
                'assigned_to' => !empty($_POST['assigned_to']) ? filter_var($_POST['assigned_to'], FILTER_VALIDATE_INT) : null,
                'sprint_id' => !empty($_POST['sprint_id']) ? filter_var($_POST['sprint_id'], FILTER_VALIDATE_INT) : null,
                'created_by' => $_SESSION['user_id']
            ];

            try {
                $this->db->query(
                    "INSERT INTO user_stories (project_id, epic_id, title, description, acceptance_criteria, story_points, priority, assigned_to, sprint_id, created_by) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                    array_values($storyData)
                );

                $storyId = $this->db->lastInsertId();
                header('Location: /gestipro/backlog?created=' . $storyId . '&project=' . $storyData['project_id']);
                exit;
            } catch (Exception $e) {
                $error = "Error al crear la user story: " . $e->getMessage();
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

        // Obtener épicas del proyecto seleccionado
        $epics = [];
        if ($project_id) {
            $epics = $this->db->fetchAll("
                SELECT * FROM epics 
                WHERE project_id = ? 
                ORDER BY priority DESC, name ASC
            ", [$project_id]);
        }

        // Obtener sprints activos del proyecto
        $sprints = [];
        if ($project_id) {
            $sprints = $this->db->fetchAll("
                SELECT * FROM sprints 
                WHERE project_id = ? AND status IN ('planning', 'active')
                ORDER BY start_date DESC
            ", [$project_id]);
        }

        // Obtener usuarios del proyecto
        $team_members = [];
        if ($project_id) {
            $team_members = $this->db->fetchAll("
                SELECT u.id, u.first_name, u.last_name, u.role
                FROM project_teams pt
                JOIN users u ON pt.user_id = u.id
                WHERE pt.project_id = ? AND u.is_active = TRUE
                ORDER BY u.first_name, u.last_name
            ", [$project_id]);
        }

        $page_title = 'Crear User Story';
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/backlog/create.php';
        include APP_PATH . '/views/layouts/footer.php';
    }
}
?>