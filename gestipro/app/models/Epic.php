<?php
class Epic {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getEpicById($id) {
        return $this->db->fetch("
            SELECT e.*, p.name as project_name, u.first_name, u.last_name
            FROM epics e
            JOIN projects p ON e.project_id = p.id
            LEFT JOIN users u ON e.created_by = u.id
            WHERE e.id = ?
        ", [$id]);
    }

    public function getEpicsByProject($projectId) {
        return $this->db->fetchAll("
            SELECT e.*, 
                   (SELECT COUNT(*) FROM user_stories us WHERE us.epic_id = e.id) as story_count,
                   (SELECT COALESCE(SUM(story_points), 0) FROM user_stories us WHERE us.epic_id = e.id) as total_points
            FROM epics e
            WHERE e.project_id = ?
            ORDER BY e.priority DESC, e.name ASC
        ", [$projectId]);
    }

    public function createEpic($epicData) {
        return $this->db->query("
            INSERT INTO epics (project_id, name, description, priority, created_by)
            VALUES (?, ?, ?, ?, ?)
        ", [
            $epicData['project_id'],
            $epicData['name'],
            $epicData['description'],
            $epicData['priority'],
            $epicData['created_by']
        ]);
    }

    public function updateEpic($id, $epicData) {
        return $this->db->query("
            UPDATE epics 
            SET name = ?, description = ?, priority = ?
            WHERE id = ?
        ", [
            $epicData['name'],
            $epicData['description'],
            $epicData['priority'],
            $id
        ]);
    }

    public function deleteEpic($id) {
        // First, unlink all user stories from this epic
        $this->db->query("UPDATE user_stories SET epic_id = NULL WHERE epic_id = ?", [$id]);
        
        // Then delete the epic
        return $this->db->query("DELETE FROM epics WHERE id = ?", [$id]);
    }

    public function getEpicStats($projectId = null) {
        $where = "1=1";
        $params = [];

        if ($projectId) {
            $where = "e.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_epics,
                COUNT(CASE WHEN priority = 'high' THEN 1 END) as high_priority_epics,
                COUNT(CASE WHEN priority = 'medium' THEN 1 END) as medium_priority_epics,
                COUNT(CASE WHEN priority = 'low' THEN 1 END) as low_priority_epics,
                COALESCE(SUM((SELECT COUNT(*) FROM user_stories us WHERE us.epic_id = e.id)), 0) as total_stories,
                COALESCE(SUM((SELECT COALESCE(SUM(story_points), 0) FROM user_stories us WHERE us.epic_id = e.id)), 0) as total_points
            FROM epics e
            WHERE $where
        ", $params);
    }

    public function getEpicsWithProgress($projectId) {
        return $this->db->fetchAll("
            SELECT 
                e.*,
                COUNT(us.id) as total_stories,
                COUNT(CASE WHEN us.status = 'done' THEN 1 END) as completed_stories,
                COALESCE(SUM(us.story_points), 0) as total_points,
                COALESCE(SUM(CASE WHEN us.status = 'done' THEN us.story_points ELSE 0 END), 0) as completed_points
            FROM epics e
            LEFT JOIN user_stories us ON e.id = us.epic_id
            WHERE e.project_id = ?
            GROUP BY e.id
            ORDER BY e.priority DESC, e.name ASC
        ", [$projectId]);
    }
}
?>