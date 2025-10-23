<?php
class Impediment {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getImpedimentById($id) {
        return $this->db->fetch("
            SELECT i.*, p.name as project_name, s.name as sprint_name, 
                   us.title as user_story_title, u.first_name, u.last_name,
                   ua.first_name as assigned_first, ua.last_name as assigned_last
            FROM impediments i
            JOIN projects p ON i.project_id = p.id
            LEFT JOIN sprints s ON i.sprint_id = s.id
            LEFT JOIN user_stories us ON i.user_story_id = us.id
            LEFT JOIN users u ON i.created_by = u.id
            LEFT JOIN users ua ON i.assigned_to = ua.id
            WHERE i.id = ?
        ", [$id]);
    }

    public function getImpedimentsByProject($projectId, $status = null) {
        $where = "i.project_id = ?";
        $params = [$projectId];

        if ($status) {
            $where .= " AND i.status = ?";
            $params[] = $status;
        }

        return $this->db->fetchAll("
            SELECT i.*, s.name as sprint_name, us.title as user_story_title,
                   u.first_name, u.last_name, ua.first_name as assigned_first, ua.last_name as assigned_last
            FROM impediments i
            LEFT JOIN sprints s ON i.sprint_id = s.id
            LEFT JOIN user_stories us ON i.user_story_id = us.id
            LEFT JOIN users u ON i.created_by = u.id
            LEFT JOIN users ua ON i.assigned_to = ua.id
            WHERE $where
            ORDER BY i.impact_level DESC, i.created_at DESC
        ", $params);
    }

    public function createImpediment($impedimentData) {
        return $this->db->query("
            INSERT INTO impediments (project_id, sprint_id, user_story_id, title, description, impact_level, assigned_to, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $impedimentData['project_id'],
            $impedimentData['sprint_id'],
            $impedimentData['user_story_id'],
            $impedimentData['title'],
            $impedimentData['description'],
            $impedimentData['impact_level'],
            $impedimentData['assigned_to'],
            $impedimentData['created_by']
        ]);
    }

    public function updateImpediment($id, $impedimentData) {
        return $this->db->query("
            UPDATE impediments 
            SET title = ?, description = ?, impact_level = ?, assigned_to = ?, status = ?, 
                resolution_time = ?, updated_at = NOW()
            WHERE id = ?
        ", [
            $impedimentData['title'],
            $impedimentData['description'],
            $impedimentData['impact_level'],
            $impedimentData['assigned_to'],
            $impedimentData['status'],
            $impedimentData['resolution_time'],
            $id
        ]);
    }

    public function updateStatus($id, $status) {
        $impediment = $this->getImpedimentById($id);
        
        if ($status === 'resolved' || $status === 'closed') {
            // Calculate resolution time in hours
            $created = new DateTime($impediment['created_at']);
            $now = new DateTime();
            $resolutionTime = $created->diff($now)->h;
            
            return $this->db->query("
                UPDATE impediments 
                SET status = ?, resolution_time = ?, updated_at = NOW()
                WHERE id = ?
            ", [$status, $resolutionTime, $id]);
        }

        return $this->db->query("
            UPDATE impediments 
            SET status = ?, updated_at = NOW()
            WHERE id = ?
        ", [$status, $id]);
    }

    public function getImpedimentStats($projectId = null) {
        $where = "1=1";
        $params = [];

        if ($projectId) {
            $where = "i.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_impediments,
                COUNT(CASE WHEN status = 'open' THEN 1 END) as open_impediments,
                COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as in_progress_impediments,
                COUNT(CASE WHEN status IN ('resolved', 'closed') THEN 1 END) as resolved_impediments,
                COUNT(CASE WHEN impact_level = 'critical' THEN 1 END) as critical_impediments,
                COUNT(CASE WHEN impact_level = 'high' THEN 1 END) as high_impediments,
                COUNT(CASE WHEN impact_level = 'medium' THEN 1 END) as medium_impediments,
                COUNT(CASE WHEN impact_level = 'low' THEN 1 END) as low_impediments,
                COUNT(CASE WHEN assigned_to IS NULL THEN 1 END) as unassigned_impediments,
                COALESCE(AVG(resolution_time), 0) as avg_resolution_time
            FROM impediments i
            WHERE $where
        ", $params);
    }

    public function getStaleImpediments($hoursThreshold = 48) {
        return $this->db->fetchAll("
            SELECT i.*, p.name as project_name, u.first_name, u.last_name
            FROM impediments i
            JOIN projects p ON i.project_id = p.id
            LEFT JOIN users u ON i.assigned_to = u.id
            WHERE i.status IN ('open', 'in_progress')
            AND TIMESTAMPDIFF(HOUR, i.created_at, NOW()) > ?
            ORDER BY i.created_at ASC
        ", [$hoursThreshold]);
    }

    public function getImpedimentsBySprint($sprintId) {
        return $this->db->fetchAll("
            SELECT i.*, us.title as user_story_title,
                   u.first_name, u.last_name, ua.first_name as assigned_first, ua.last_name as assigned_last
            FROM impediments i
            LEFT JOIN user_stories us ON i.user_story_id = us.id
            LEFT JOIN users u ON i.created_by = u.id
            LEFT JOIN users ua ON i.assigned_to = ua.id
            WHERE i.sprint_id = ?
            ORDER BY i.impact_level DESC, i.created_at DESC
        ", [$sprintId]);
    }
}
?>