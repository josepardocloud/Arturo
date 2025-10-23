<?php
class Sprint {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getSprintById($id) {
        return $this->db->fetch("
            SELECT s.*, p.name as project_name
            FROM sprints s
            JOIN projects p ON s.project_id = p.id
            WHERE s.id = ?
        ", [$id]);
    }

    public function getActiveSprints($projectId = null) {
        $where = "s.status = 'active'";
        $params = [];

        if ($projectId) {
            $where .= " AND s.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetchAll("
            SELECT s.*, p.name as project_name
            FROM sprints s
            JOIN projects p ON s.project_id = p.id
            WHERE $where
            ORDER BY s.end_date ASC
        ", $params);
    }

    public function createSprint($sprintData) {
        return $this->db->query("
            INSERT INTO sprints (project_id, name, goal, start_date, end_date, created_by)
            VALUES (?, ?, ?, ?, ?, ?)
        ", [
            $sprintData['project_id'],
            $sprintData['name'],
            $sprintData['goal'],
            $sprintData['start_date'],
            $sprintData['end_date'],
            $sprintData['created_by']
        ]);
    }

    public function updateSprint($id, $sprintData) {
        return $this->db->query("
            UPDATE sprints 
            SET name = ?, goal = ?, start_date = ?, end_date = ?, status = ?, velocity = ?, completed_story_points = ?
            WHERE id = ?
        ", [
            $sprintData['name'],
            $sprintData['goal'],
            $sprintData['start_date'],
            $sprintData['end_date'],
            $sprintData['status'],
            $sprintData['velocity'],
            $sprintData['completed_story_points'],
            $id
        ]);
    }

    public function completeSprint($id) {
        // Calcular métricas antes de completar
        $metrics = $this->calculateSprintMetrics($id);
        
        return $this->db->query("
            UPDATE sprints 
            SET status = 'completed', 
                velocity = ?,
                completed_story_points = ?
            WHERE id = ?
        ", [$metrics['velocity'], $metrics['completed_points'], $id]);
    }

    public function calculateSprintMetrics($sprintId) {
        $metrics = $this->db->fetch("
            SELECT 
                COALESCE(SUM(story_points), 0) as total_points,
                COALESCE(SUM(CASE WHEN status = 'done' THEN story_points ELSE 0 END), 0) as completed_points,
                COUNT(CASE WHEN status = 'done' THEN 1 END) as completed_stories
            FROM user_stories 
            WHERE sprint_id = ?
        ", [$sprintId]);

        $sprint = $this->getSprintById($sprintId);
        $duration = (strtotime($sprint['end_date']) - strtotime($sprint['start_date'])) / (60 * 60 * 24) + 1;
        
        $metrics['velocity'] = $duration > 0 ? $metrics['completed_points'] / $duration : 0;
        $metrics['completion_rate'] = $metrics['total_points'] > 0 ? ($metrics['completed_points'] / $metrics['total_points']) * 100 : 0;

        return $metrics;
    }

    public function getSprintBurndownData($sprintId) {
        $sprint = $this->getSprintById($sprintId);
        $startDate = new DateTime($sprint['start_date']);
        $endDate = new DateTime($sprint['end_date']);
        
        $burndownData = [];
        $currentDate = clone $startDate;
        
        while ($currentDate <= $endDate) {
            $dateStr = $currentDate->format('Y-m-d');
            
            $remainingWork = $this->db->fetch("
                SELECT COALESCE(SUM(us.story_points), 0) as remaining_points
                FROM user_stories us
                WHERE us.sprint_id = ? 
                AND (us.status != 'done' OR DATE(us.updated_at) > ?)
            ", [$sprintId, $dateStr]);
            
            $burndownData[] = [
                'date' => $dateStr,
                'remaining_points' => $remainingWork['remaining_points']
            ];
            
            $currentDate->modify('+1 day');
        }
        
        return $burndownData;
    }

    public function getSprintTeamVelocity($projectId, $limit = 6) {
        return $this->db->fetchAll("
            SELECT s.name, s.velocity, s.completed_story_points, s.start_date, s.end_date
            FROM sprints s
            WHERE s.project_id = ? AND s.status = 'completed'
            ORDER BY s.end_date DESC
            LIMIT ?
        ", [$projectId, $limit]);
    }
}
?>