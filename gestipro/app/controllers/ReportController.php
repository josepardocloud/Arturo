<?php
class ReportController {
    private $auth;
    private $db;

    public function __construct() {
        $this->auth = new Auth();
        $this->db = new Database();
        $this->auth->requireAuth();
    }

    public function sprint() {
        $sprint_id = $_GET['sprint'] ?? null;

        if (!$sprint_id) {
            header('Location: /gestipro/sprints');
            exit;
        }

        $sprint = $this->db->fetch("
            SELECT s.*, p.name as project_name
            FROM sprints s
            JOIN projects p ON s.project_id = p.id
            WHERE s.id = ?
        ", [$sprint_id]);

        if (!$sprint) {
            http_response_code(404);
            include APP_PATH . '/views/errors/404.php';
            return;
        }

        // Obtener métricas del sprint
        $metrics = $this->db->fetch("
            SELECT 
                COUNT(*) as total_stories,
                COUNT(CASE WHEN status = 'done' THEN 1 END) as completed_stories,
                COUNT(CASE WHEN status IN ('todo', 'in_progress', 'review') THEN 1 END) as in_progress_stories,
                COALESCE(SUM(story_points), 0) as total_points,
                COALESCE(SUM(CASE WHEN status = 'done' THEN story_points ELSE 0 END), 0) as completed_points,
                COALESCE(AVG(CASE WHEN status = 'done' THEN story_points ELSE NULL END), 0) as avg_points_completed,
                COUNT(DISTINCT assigned_to) as team_members_involved
            FROM user_stories 
            WHERE sprint_id = ?
        ", [$sprint_id]);

        // Obtener user stories del sprint
        $user_stories = $this->db->fetchAll("
            SELECT us.*, u.first_name, u.last_name
            FROM user_stories us
            LEFT JOIN users u ON us.assigned_to = u.id
            WHERE us.sprint_id = ?
            ORDER BY us.status, us.priority DESC
        ", [$sprint_id]);

        // Obtener impedimentos del sprint
        $impediments = $this->db->fetchAll("
            SELECT i.*, u.first_name, u.last_name
            FROM impediments i
            LEFT JOIN users u ON i.assigned_to = u.id
            WHERE i.sprint_id = ?
            ORDER BY i.impact_level DESC, i.created_at DESC
        ", [$sprint_id]);

        // Obtener daily scrums
        $daily_scrums = $this->db->fetchAll("
            SELECT ds.*, u.first_name, u.last_name
            FROM daily_scrums ds
            JOIN users u ON ds.user_id = u.id
            WHERE ds.sprint_id = ?
            ORDER BY ds.date DESC
        ", [$sprint_id]);

        // Calcular velocity
        $duration = (strtotime($sprint['end_date']) - strtotime($sprint['start_date'])) / (60 * 60 * 24) + 1;
        $velocity = $duration > 0 ? $metrics['completed_points'] / $duration : 0;

        $page_title = 'Reporte de Sprint: ' . $sprint['name'];
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/reports/sprint.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function project() {
        $project_id = $_GET['project'] ?? null;

        if (!$project_id) {
            header('Location: /gestipro/projects');
            exit;
        }

        $project = $this->db->fetch("
            SELECT p.*, 
                   u1.first_name as po_first_name, u1.last_name as po_last_name,
                   u2.first_name as sm_first_name, u2.last_name as sm_last_name
            FROM projects p
            LEFT JOIN users u1 ON p.product_owner_id = u1.id
            LEFT JOIN users u2 ON p.scrum_master_id = u2.id
            WHERE p.id = ?
        ", [$project_id]);

        if (!$project) {
            http_response_code(404);
            include APP_PATH . '/views/errors/404.php';
            return;
        }

        // Obtener métricas del proyecto
        $metrics = $this->db->fetch("
            SELECT 
                COUNT(*) as total_stories,
                COUNT(CASE WHEN status = 'done' THEN 1 END) as completed_stories,
                COUNT(CASE WHEN status IN ('todo', 'in_progress', 'review') THEN 1 END) as in_progress_stories,
                COUNT(CASE WHEN status = 'backlog' THEN 1 END) as backlog_stories,
                COALESCE(SUM(story_points), 0) as total_points,
                COALESCE(SUM(CASE WHEN status = 'done' THEN story_points ELSE 0 END), 0) as completed_points,
                COUNT(DISTINCT sprint_id) as total_sprints,
                COUNT(DISTINCT assigned_to) as team_members
            FROM user_stories 
            WHERE project_id = ?
        ", [$project_id]);

        // Obtener sprints del proyecto
        $sprints = $this->db->fetchAll("
            SELECT s.*,
                   (SELECT COUNT(*) FROM user_stories us WHERE us.sprint_id = s.id) as total_stories,
                   (SELECT COUNT(*) FROM user_stories us WHERE us.sprint_id = s.id AND us.status = 'done') as completed_stories,
                   (SELECT COALESCE(SUM(story_points), 0) FROM user_stories us WHERE us.sprint_id = s.id AND us.status = 'done') as completed_points
            FROM sprints s
            WHERE s.project_id = ?
            ORDER BY s.start_date DESC
        ", [$project_id]);

        // Obtener riesgos del proyecto
        $risks = $this->db->fetchAll("
            SELECT r.*, u.first_name, u.last_name
            FROM risks r
            LEFT JOIN users u ON r.assigned_to = u.id
            WHERE r.project_id = ?
            ORDER BY r.exposure DESC
        ", [$project_id]);

        // Obtener equipo del proyecto
        $team = $this->db->fetchAll("
            SELECT u.id, u.first_name, u.last_name, u.role, pt.role as team_role
            FROM project_teams pt
            JOIN users u ON pt.user_id = u.id
            WHERE pt.project_id = ?
            ORDER BY u.first_name, u.last_name
        ", [$project_id]);

        // Obtener stakeholders
        $stakeholders = $this->db->fetchAll("
            SELECT s.*
            FROM stakeholders s
            WHERE s.project_id = ?
            ORDER BY s.power_level DESC, s.interest_level DESC
        ", [$project_id]);

        $page_title = 'Reporte de Proyecto: ' . $project['name'];
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/reports/project.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function risks() {
        $project_id = $_GET['project'] ?? null;

        if (!$project_id) {
            header('Location: /gestipro/projects');
            exit;
        }

        $project = $this->db->fetch("
            SELECT p.name 
            FROM projects p 
            WHERE p.id = ?
        ", [$project_id]);

        if (!$project) {
            http_response_code(404);
            include APP_PATH . '/views/errors/404.php';
            return;
        }

        // Obtener riesgos
        $risks = $this->db->fetchAll("
            SELECT r.*, u.first_name, u.last_name
            FROM risks r
            LEFT JOIN users u ON r.assigned_to = u.id
            WHERE r.project_id = ?
            ORDER BY r.exposure DESC, r.created_at DESC
        ", [$project_id]);

        // Estadísticas de riesgos
        $risk_stats = $this->db->fetch("
            SELECT 
                COUNT(*) as total_risks,
                COUNT(CASE WHEN exposure >= 16 THEN 1 END) as critical_risks,
                COUNT(CASE WHEN exposure BETWEEN 12 AND 15 THEN 1 END) as high_risks,
                COUNT(CASE WHEN exposure BETWEEN 8 AND 11 THEN 1 END) as medium_risks,
                COUNT(CASE WHEN exposure <= 7 THEN 1 END) as low_risks,
                COUNT(CASE WHEN status = 'open' THEN 1 END) as open_risks,
                COUNT(CASE WHEN status = 'monitoring' THEN 1 END) as monitoring_risks,
                COUNT(CASE WHEN status = 'closed' THEN 1 END) as closed_risks
            FROM risks
            WHERE project_id = ?
        ", [$project_id]);

        $page_title = 'Reporte de Riesgos: ' . $project['name'];
        include APP_PATH . '/views/layouts/header.php';
        include APP_PATH . '/views/reports/risks.php';
        include APP_PATH . '/views/layouts/footer.php';
    }

    public function export($format, $type) {
        $this->auth->requireRole('admin|project_manager');

        $project_id = $_GET['project'] ?? null;
        $sprint_id = $_GET['sprint'] ?? null;

        switch ($type) {
            case 'sprint':
                $this->exportSprintReport($format, $sprint_id);
                break;
            case 'project':
                $this->exportProjectReport($format, $project_id);
                break;
            case 'risks':
                $this->exportRisksReport($format, $project_id);
                break;
            default:
                http_response_code(404);
                include APP_PATH . '/views/errors/404.php';
        }
    }

    private function exportSprintReport($format, $sprint_id) {
        // Implementar exportación de reporte de sprint
        if ($format === 'pdf') {
            // Generar PDF
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="sprint_report.pdf"');
            // Aquí iría la generación del PDF
        } else {
            // Generar Excel
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="sprint_report.xlsx"');
            // Aquí iría la generación del Excel
        }
    }

    private function exportProjectReport($format, $project_id) {
        // Implementar exportación de reporte de proyecto
        if ($format === 'pdf') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="project_report.pdf"');
        } else {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="project_report.xlsx"');
        }
    }

    private function exportRisksReport($format, $project_id) {
        // Implementar exportación de reporte de riesgos
        if ($format === 'pdf') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="risks_report.pdf"');
        } else {
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="risks_report.xlsx"');
        }
    }
}
?>