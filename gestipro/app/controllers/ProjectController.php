<?php
class ProjectController {
    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = new Database();
        $this->auth->requireAuth();
    }

    public function index() {
        $user = $this->auth->getUser();
        
        // Obtener proyectos según el rol
        if ($this->auth->hasRole('admin')) {
            $projects = $this->db->fetchAll("
                SELECT p.*, 
                       u1.first_name as po_first_name, u1.last_name as po_last_name,
                       u2.first_name as sm_first_name, u2.last_name as sm_last_name,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id) as total_stories,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id AND us.status = 'done') as completed_stories
                FROM projects p
                LEFT JOIN users u1 ON p.product_owner_id = u1.id
                LEFT JOIN users u2 ON p.scrum_master_id = u2.id
                ORDER BY p.created_at DESC
            ");
        } else {
            $projects = $this->db->fetchAll("
                SELECT p.*, 
                       u1.first_name as po_first_name, u1.last_name as po_last_name,
                       u2.first_name as sm_first_name, u2.last_name as sm_last_name,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id) as total_stories,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id AND us.status = 'done') as completed_stories
                FROM projects p
                LEFT JOIN users u1 ON p.product_owner_id = u1.id
                LEFT JOIN users u2 ON p.scrum_master_id = u2.id
                LEFT JOIN project_teams pt ON p.id = pt.project_id
                WHERE p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR p.created_by = ?
                GROUP BY p.id
                ORDER BY p.created_at DESC
            ", [$user['id'], $user['id'], $user['id'], $user['id']]);
        }

        $page_title = 'Gestión de Proyectos';
        $page_actions = [
            ['url' => '/gestipro/projects/create', 'text' => 'Nuevo Proyecto', 'icon' => 'fas fa-plus', 'type' => 'success']
        ];
        
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/projects/index.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function create() {
        $this->auth->requireRole('admin|project_manager');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $projectData = [
                'name' => filter_var($_POST['name'], FILTER_SANITIZE_STRING),
                'description' => filter_var($_POST['description'], FILTER_SANITIZE_STRING),
                'product_owner_id' => filter_var($_POST['product_owner_id'], FILTER_VALIDATE_INT),
                'scrum_master_id' => filter_var($_POST['scrum_master_id'], FILTER_VALIDATE_INT),
                'methodology' => filter_var($_POST['methodology'], FILTER_SANITIZE_STRING),
                'status' => 'planning',
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'budget' => filter_var($_POST['budget'], FILTER_VALIDATE_FLOAT),
                'created_by' => $_SESSION['user_id']
            ];

            try {
                $this->db->query(
                    "INSERT INTO projects (name, description, product_owner_id, scrum_master_id, methodology, status, start_date, end_date, budget, created_by) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                    array_values($projectData)
                );

                $projectId = $this->db->lastInsertId();

                // Agregar equipo si se especificó
                if (isset($_POST['team_members']) && is_array($_POST['team_members'])) {
                    foreach ($_POST['team_members'] as $memberId) {
                        $this->db->query(
                            "INSERT INTO project_teams (project_id, user_id, role) VALUES (?, ?, 'developer')",
                            [$projectId, $memberId]
                        );
                    }
                }

                header('Location: /gestipro/projects/view/' . $projectId . '?created=1');
                exit;
            } catch (Exception $e) {
                $error = "Error al crear el proyecto: " . $e->getMessage();
            }
        }

        // Obtener usuarios para selectores
        $users = $this->db->fetchAll("
            SELECT id, first_name, last_name, role 
            FROM users 
            WHERE is_active = TRUE 
            AND role IN ('product_owner', 'scrum_master', 'developer', 'tester')
            ORDER BY first_name, last_name
        ");

        $page_title = 'Crear Nuevo Proyecto';
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/projects/create.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function view($id) {
        $project = $this->db->fetch("
            SELECT p.*, 
                   u1.first_name as po_first_name, u1.last_name as po_last_name,
                   u2.first_name as sm_first_name, u2.last_name as sm_last_name,
                   uc.first_name as created_by_first, uc.last_name as created_by_last
            FROM projects p
            LEFT JOIN users u1 ON p.product_owner_id = u1.id
            LEFT JOIN users u2 ON p.scrum_master_id = u2.id
            LEFT JOIN users uc ON p.created_by = uc.id
            WHERE p.id = ?
        ", [$id]);

        if (!$project) {
            http_response_code(404);
            include APP_PATH . '/views/errors/404.php';
            return;
        }

        // Obtener equipo del proyecto
        $team = $this->db->fetchAll("
            SELECT u.id, u.first_name, u.last_name, u.role, pt.role as team_role
            FROM project_teams pt
            JOIN users u ON pt.user_id = u.id
            WHERE pt.project_id = ?
        ", [$id]);

        // Obtener estadísticas del proyecto
        $stats = $this->db->fetch("
            SELECT 
                COUNT(*) as total_stories,
                COUNT(CASE WHEN status = 'done' THEN 1 END) as completed_stories,
                COUNT(CASE WHEN status IN ('todo', 'in_progress', 'review') THEN 1 END) as in_progress_stories,
                COUNT(CASE WHEN status = 'backlog' THEN 1 END) as backlog_stories,
                COALESCE(SUM(story_points), 0) as total_points,
                COALESCE(SUM(CASE WHEN status = 'done' THEN story_points ELSE 0 END), 0) as completed_points
            FROM user_stories 
            WHERE project_id = ?
        ", [$id]);

        // Obtener sprints activos
        $active_sprints = $this->db->fetchAll("
            SELECT * FROM sprints 
            WHERE project_id = ? AND status = 'active'
            ORDER BY start_date DESC
        ", [$id]);

        // Obtener riesgos del proyecto
        $risks = $this->db->fetchAll("
            SELECT r.*, u.first_name, u.last_name
            FROM risks r
            LEFT JOIN users u ON r.assigned_to = u.id
            WHERE r.project_id = ?
            ORDER BY r.exposure DESC
        ", [$id]);

        $page_title = $project['name'];
        $page_actions = [
            ['url' => '/gestipro/sprints/create?project=' . $id, 'text' => 'Nuevo Sprint', 'icon' => 'fas fa-plus', 'type' => 'primary'],
            ['url' => '/gestipro/backlog?project=' . $id, 'text' => 'Backlog', 'icon' => 'fas fa-list', 'type' => 'info']
        ];

        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/projects/view.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function edit($id) {
        $this->auth->requireRole('admin|project_manager');

        $project = $this->db->fetch("SELECT * FROM projects WHERE id = ?", [$id]);
        
        if (!$project) {
            http_response_code(404);
            include APP_PATH . '/views/errors/404.php';
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $projectData = [
                'name' => filter_var($_POST['name'], FILTER_SANITIZE_STRING),
                'description' => filter_var($_POST['description'], FILTER_SANITIZE_STRING),
                'product_owner_id' => filter_var($_POST['product_owner_id'], FILTER_VALIDATE_INT),
                'scrum_master_id' => filter_var($_POST['scrum_master_id'], FILTER_VALIDATE_INT),
                'methodology' => filter_var($_POST['methodology'], FILTER_SANITIZE_STRING),
                'status' => filter_var($_POST['status'], FILTER_SANITIZE_STRING),
                'start_date' => $_POST['start_date'],
                'end_date' => $_POST['end_date'],
                'budget' => filter_var($_POST['budget'], FILTER_VALIDATE_FLOAT),
                'id' => $id
            ];

            try {
                $this->db->query(
                    "UPDATE projects SET name = ?, description = ?, product_owner_id = ?, scrum_master_id = ?, 
                     methodology = ?, status = ?, start_date = ?, end_date = ?, budget = ?, updated_at = NOW()
                     WHERE id = ?",
                    array_values($projectData)
                );

                header('Location: /gestipro/projects/view/' . $id . '?updated=1');
                exit;
            } catch (Exception $e) {
                $error = "Error al actualizar el proyecto: " . $e->getMessage();
            }
        }

        $users = $this->db->fetchAll("
            SELECT id, first_name, last_name, role 
            FROM users 
            WHERE is_active = TRUE 
            AND role IN ('product_owner', 'scrum_master', 'developer', 'tester')
            ORDER BY first_name, last_name
        ");

        $page_title = 'Editar Proyecto: ' . $project['name'];
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/projects/edit.php';
        include APP_PATH . '/views/layouts/footer.php';
    }
}
?>