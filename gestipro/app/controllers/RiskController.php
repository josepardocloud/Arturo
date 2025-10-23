<?php
class RiskController {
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

        // Obtener riesgos
        $where_conditions = [];
        $params = [];

        if ($project_id) {
            $where_conditions[] = "r.project_id = ?";
            $params[] = $project_id;
        } else {
            // Si no hay proyecto específico, mostrar solo proyectos accesibles
            $accessible_projects = $this->db->fetchAll("
                SELECT p.id FROM projects p
                LEFT JOIN project_teams pt ON p.id = pt.project_id
                WHERE p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR ? IN ('admin', 'project_manager')
            ", [$_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_id'], $_SESSION['user_role']]);
            
            if ($accessible_projects) {
                $project_ids = array_column($accessible_projects, 'id');
                $placeholders = str_repeat('?,', count($project_ids) - 1) . '?';
                $where_conditions[] = "r.project_id IN ($placeholders)";
                $params = array_merge($params, $project_ids);
            }
        }

        $where_sql = $where_conditions ? "WHERE " . implode(" AND ", $where_conditions) : "";

        $risks = $this->db->fetchAll("
            SELECT r.*, p.name as project_name, u.first_name, u.last_name
            FROM risks r
            JOIN projects p ON r.project_id = p.id
            LEFT JOIN users u ON r.assigned_to = u.id
            $where_sql
            ORDER BY r.exposure DESC, r.created_at DESC
        ", $params);

        // Estadísticas de riesgos
        $risk_stats = $this->db->fetch("
            SELECT 
                COUNT(*) as total_risks,
                COUNT(CASE WHEN exposure >= 16 THEN 1 END) as critical_risks,
                COUNT(CASE WHEN exposure BETWEEN 12 AND 15 THEN 1 END) as high_risks,
                COUNT(CASE WHEN exposure BETWEEN 8 AND 11 THEN 1 END) as medium_risks,
                COUNT(CASE WHEN exposure <= 7 THEN 1 END) as low_risks
            FROM risks r
            $where_sql
        ", $params);

        $page_title = 'Gestión de Riesgos';
        $page_actions = [
            ['url' => '/gestipro/risks/create?project=' . $project_id, 'text' => 'Nuevo Riesgo', 'icon' => 'fas fa-plus', 'type' => 'success'],
            ['url' => '/gestipro/risks?view=matrix&project=' . $project_id, 'text' => 'Matriz de Riesgos', 'icon' => 'fas fa-th', 'type' => 'info']
        ];
        
        include APP_PATH . '/views/layouts/header.php';
        
        if (isset($_GET['view']) && $_GET['view'] === 'matrix') {
            include APP_PATH . '/views/risks/matrix.php';
        } else {
            include APP_PATH . '/views/risks/index.php';
        }
        
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function create() {
        $this->auth->requireRole('admin|project_manager|scrum_master');

        $project_id = $_GET['project'] ?? null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $riskData = [
                'project_id' => filter_var($_POST['project_id'], FILTER_VALIDATE_INT),
                'title' => filter_var($_POST['title'], FILTER_SANITIZE_STRING),
                'description' => filter_var($_POST['description'], FILTER_SANITIZE_STRING),
                'category' => filter_var($_POST['category'], FILTER_SANITIZE_STRING),
                'probability' => filter_var($_POST['probability'], FILTER_VALIDATE_INT),
                'impact' => filter_var($_POST['impact'], FILTER_VALIDATE_INT),
                'strategy' => filter_var($_POST['strategy'], FILTER_SANITIZE_STRING),
                'assigned_to' => !empty($_POST['assigned_to']) ? filter_var($_POST['assigned_to'], FILTER_VALIDATE_INT) : null,
                'created_by' => $_SESSION['user_id']
            ];

            try {
                $this->db->query(
                    "INSERT INTO risks (project_id, title, description, category, probability, impact, strategy, assigned_to, created_by) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                    array_values($riskData)
                );

                $riskId = $this->db->lastInsertId();
                
                // Crear notificación si es un riesgo crítico
                $exposure = $riskData['probability'] * $riskData['impact'];
                if ($exposure >= 12) {
                    $this->createRiskNotification($riskId, $exposure);
                }

                header('Location: /gestipro/risks?created=' . $riskId . '&project=' . $riskData['project_id']);
                exit;
            } catch (Exception $e) {
                $error = "Error al crear el riesgo: " . $e->getMessage();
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

        // Obtener usuarios para asignación
        $users = $this->db->fetchAll("
            SELECT id, first_name, last_name, role 
            FROM users 
            WHERE is_active = TRUE 
            AND role IN ('project_manager', 'scrum_master', 'product_owner')
            ORDER BY first_name, last_name
        ");

        $page_title = 'Registrar Nuevo Riesgo';
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/risks/create.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    private function createRiskNotification($riskId, $exposure) {
        $risk = $this->db->fetch("
            SELECT r.title, p.name as project_name 
            FROM risks r 
            JOIN projects p ON r.project_id = p.id 
            WHERE r.id = ?
        ", [$riskId]);

        if ($risk) {
            // Notificar a administradores y project managers
            $admins = $this->db->fetchAll("
                SELECT id FROM users 
                WHERE role IN ('admin', 'project_manager') AND is_active = TRUE
            ");

            foreach ($admins as $admin) {
                $this->db->query("
                    INSERT INTO notifications (user_id, title, message, type, related_entity_type, related_entity_id)
                    VALUES (?, 'Riesgo Crítico Detectado', ?, 'risk', 'risk', ?)
                ", [
                    $admin['id'],
                    "Se ha registrado un riesgo crítico (Exposición: $exposure) en el proyecto '{$risk['project_name']}': {$risk['title']}",
                    $riskId
                ]);
            }
        }
    }
}
?>