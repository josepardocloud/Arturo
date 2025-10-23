<?php
class DashboardController {
    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = new Database();
        $this->auth->requireAuth();
    }

    public function executive() {
        $user = $this->auth->getUser();
        
        // Estadísticas para dashboard ejecutivo
        $stats = [
            'total_projects' => $this->db->fetch("SELECT COUNT(*) as count FROM projects")['count'],
            'active_projects' => $this->db->fetch("SELECT COUNT(*) as count FROM projects WHERE status = 'active'")['count'],
            'total_users' => $this->db->fetch("SELECT COUNT(*) as count FROM users WHERE is_active = TRUE")['count'],
            'high_risks' => $this->db->fetch("SELECT COUNT(*) as count FROM risks WHERE exposure >= 12")['count']
        ];

        // Proyectos recientes
        $recent_projects = $this->db->fetchAll("
            SELECT p.*, u1.first_name as po_first_name, u1.last_name as po_last_name,
                   u2.first_name as sm_first_name, u2.last_name as sm_last_name
            FROM projects p
            LEFT JOIN users u1 ON p.product_owner_id = u1.id
            LEFT JOIN users u2 ON p.scrum_master_id = u2.id
            ORDER BY p.created_at DESC LIMIT 5
        ");

        // Riesgos críticos
        $critical_risks = $this->db->fetchAll("
            SELECT r.*, p.name as project_name
            FROM risks r
            JOIN projects p ON r.project_id = p.id
            WHERE r.exposure >= 12 AND r.status = 'open'
            ORDER BY r.exposure DESC LIMIT 5
        ");

        include APP_PATH . '/views/dashboard/executive.php';
    }

    public function project() {
        $user = $this->auth->getUser();
        
        // Obtener proyectos del usuario
        if ($this->auth->hasRole('admin')) {
            $projects = $this->db->fetchAll("
                SELECT p.*, 
                       (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id) as total_stories,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id AND us.status = 'done') as completed_stories
                FROM projects p
                ORDER BY p.created_at DESC
            ");
        } else {
            $projects = $this->db->fetchAll("
                SELECT p.*, 
                       (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id) as total_stories,
                       (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id AND us.status = 'done') as completed_stories
                FROM projects p
                LEFT JOIN project_teams pt ON p.id = pt.project_id
                WHERE p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ?
                GROUP BY p.id
                ORDER BY p.created_at DESC
            ", [$user['id'], $user['id'], $user['id']]);
        }

        include APP_PATH . '/views/dashboard/project.php';
    }

    public function team() {
        $user = $this->auth->getUser();
        
        // Obtener user stories asignadas al usuario
        $user_stories = $this->db->fetchAll("
            SELECT us.*, p.name as project_name, s.name as sprint_name
            FROM user_stories us
            JOIN projects p ON us.project_id = p.id
            LEFT JOIN sprints s ON us.sprint_id = s.id
            WHERE us.assigned_to = ?
            ORDER BY us.priority DESC, us.created_at DESC
        ", [$user['id']]);

        // Obtener impedimentos asignados
        $impediments = $this->db->fetchAll("
            SELECT i.*, p.name as project_name
            FROM impediments i
            JOIN projects p ON i.project_id = p.id
            WHERE i.assigned_to = ? AND i.status IN ('open', 'in_progress')
            ORDER BY i.impact_level DESC, i.created_at DESC
        ", [$user['id']]);

        include APP_PATH . '/views/dashboard/team.php';
    }
}
?>