<?php
class Metric {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getSprintVelocity($projectId, $sprintCount = 6) {
        return $this->db->fetchAll("
            SELECT 
                s.name,
                s.start_date,
                s.end_date,
                s.velocity,
                s.completed_story_points,
                COUNT(us.id) as total_stories,
                COUNT(CASE WHEN us.status = 'done' THEN 1 END) as completed_stories
            FROM sprints s
            LEFT JOIN user_stories us ON s.id = us.sprint_id
            WHERE s.project_id = ? AND s.status = 'completed'
            GROUP BY s.id, s.name, s.start_date, s.end_date, s.velocity, s.completed_story_points
            ORDER BY s.end_date DESC
            LIMIT ?
        ", [$projectId, $sprintCount]);
    }

    public function getCycleTimeMetrics($projectId) {
        return $this->db->fetchAll("
            SELECT 
                us.story_points,
                DATEDIFF(us.updated_at, us.created_at) as cycle_time_days,
                us.priority,
                us.status
            FROM user_stories us
            WHERE us.project_id = ? AND us.status = 'done'
            ORDER BY us.updated_at DESC
        ", [$projectId]);
    }

    public function getCumulativeFlowData($projectId, $days = 30) {
        return $this->db->fetchAll("
            SELECT 
                DATE(created_at) as date,
                COUNT(CASE WHEN status = 'backlog' THEN 1 END) as backlog,
                COUNT(CASE WHEN status = 'todo' THEN 1 END) as todo,
                COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as in_progress,
                COUNT(CASE WHEN status = 'review' THEN 1 END) as review,
                COUNT(CASE WHEN status = 'done' THEN 1 END) as done
            FROM user_stories
            WHERE project_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            GROUP BY DATE(created_at)
            ORDER BY date ASC
        ", [$projectId, $days]);
    }

    public function getThroughputMetrics($projectId, $sprintCount = 6) {
        return $this->db->fetchAll("
            SELECT 
                s.name,
                s.start_date,
                s.end_date,
                COUNT(us.id) as stories_completed,
                COALESCE(SUM(us.story_points), 0) as points_completed
            FROM sprints s
            LEFT JOIN user_stories us ON s.id = us.sprint_id AND us.status = 'done'
            WHERE s.project_id = ? AND s.status = 'completed'
            GROUP BY s.id, s.name, s.start_date, s.end_date
            ORDER BY s.end_date DESC
            LIMIT ?
        ", [$projectId, $sprintCount]);
    }

    public function getDefectMetrics($projectId) {
        // This would integrate with a defect tracking system
        // For now, returning placeholder data structure
        return [
            'total_defects' => 0,
            'defects_resolved' => 0,
            'defect_density' => 0,
            'rework_percentage' => 0
        ];
    }

    public function getTeamPerformance($projectId) {
        return $this->db->fetchAll("
            SELECT 
                u.id,
                u.first_name,
                u.last_name,
                COUNT(us.id) as stories_assigned,
                COUNT(CASE WHEN us.status = 'done' THEN 1 END) as stories_completed,
                COALESCE(SUM(CASE WHEN us.status = 'done' THEN us.story_points ELSE 0 END), 0) as points_completed,
                COALESCE(AVG(CASE WHEN us.status = 'done' THEN DATEDIFF(us.updated_at, us.created_at) ELSE NULL END), 0) as avg_cycle_time
            FROM project_teams pt
            JOIN users u ON pt.user_id = u.id
            LEFT JOIN user_stories us ON u.id = us.assigned_to AND us.project_id = pt.project_id
            WHERE pt.project_id = ?
            GROUP BY u.id, u.first_name, u.last_name
            ORDER BY points_completed DESC
        ", [$projectId]);
    }

    public function getProjectHealth($projectId) {
        $stats = $this->db->fetch("
            SELECT 
                p.name,
                p.status,
                p.start_date,
                p.end_date,
                COUNT(us.id) as total_stories,
                COUNT(CASE WHEN us.status = 'done' THEN 1 END) as completed_stories,
                COALESCE(SUM(us.story_points), 0) as total_points,
                COALESCE(SUM(CASE WHEN us.status = 'done' THEN us.story_points ELSE 0 END), 0) as completed_points,
                COUNT(DISTINCT s.id) as total_sprints,
                COUNT(DISTINCT CASE WHEN s.status = 'completed' THEN s.id END) as completed_sprints,
                COUNT(DISTINCT r.id) as total_risks,
                COUNT(DISTINCT CASE WHEN r.exposure >= 12 THEN r.id END) as high_risks,
                COUNT(DISTINCT i.id) as total_impediments,
                COUNT(DISTINCT CASE WHEN i.status IN ('open', 'in_progress') THEN i.id END) as active_impediments
            FROM projects p
            LEFT JOIN user_stories us ON p.id = us.project_id
            LEFT JOIN sprints s ON p.id = s.project_id
            LEFT JOIN risks r ON p.id = r.project_id
            LEFT JOIN impediments i ON p.id = i.project_id
            WHERE p.id = ?
            GROUP BY p.id, p.name, p.status, p.start_date, p.end_date
        ", [$projectId]);

        // Calculate health score (simplified)
        $healthScore = 0;
        
        if ($stats['total_stories'] > 0) {
            $completionRate = ($stats['completed_stories'] / $stats['total_stories']) * 100;
            $healthScore += $completionRate * 0.4; // 40% weight
        }

        if ($stats['total_sprints'] > 0) {
            $sprintCompletionRate = ($stats['completed_sprints'] / $stats['total_sprints']) * 100;
            $healthScore += $sprintCompletionRate * 0.3; // 30% weight
        }

        // Risk factor (30% weight)
        $riskFactor = 0;
        if ($stats['total_risks'] > 0) {
            $riskFactor = (1 - ($stats['high_risks'] / $stats['total_risks'])) * 100;
        } else {
            $riskFactor = 100;
        }
        $healthScore += $riskFactor * 0.3;

        $stats['health_score'] = min(100, max(0, round($healthScore)));
        $stats['health_status'] = $this->getHealthStatus($stats['health_score']);

        return $stats;
    }

    private function getHealthStatus($score) {
        if ($score >= 80) return 'healthy';
        if ($score >= 60) return 'moderate';
        if ($score >= 40) return 'at_risk';
        return 'critical';
    }

    public function getBurndownData($sprintId) {
        $sprint = $this->db->fetch("
            SELECT start_date, end_date 
            FROM sprints 
            WHERE id = ?
        ", [$sprintId]);

        if (!$sprint) return [];

        $startDate = new DateTime($sprint['start_date']);
        $endDate = new DateTime($sprint['end_date']);
        
        $burndownData = [];
        $currentDate = clone $startDate;

        while ($currentDate <= $endDate) {
            $dateStr = $currentDate->format('Y-m-d');
            
            $workRemaining = $this->db->fetch("
                SELECT COALESCE(SUM(us.story_points), 0) as remaining_points
                FROM user_stories us
                WHERE us.sprint_id = ? 
                AND (us.status != 'done' OR DATE(us.updated_at) > ?)
            ", [$sprintId, $dateStr]);
            
            $burndownData[] = [
                'date' => $dateStr,
                'remaining_points' => $workRemaining['remaining_points'],
                'ideal_points' => $this->calculateIdealBurndown($sprintId, $dateStr)
            ];
            
            $currentDate->modify('+1 day');
        }

        return $burndownData;
    }

    private function calculateIdealBurndown($sprintId, $targetDate) {
        $sprint = $this->db->fetch("
            SELECT start_date, end_date 
            FROM sprints 
            WHERE id = ?
        ", [$sprintId]);

        $totalPoints = $this->db->fetch("
            SELECT COALESCE(SUM(story_points), 0) as total_points
            FROM user_stories 
            WHERE sprint_id = ?
        ", [$sprintId])['total_points'];

        $startDate = new DateTime($sprint['start_date']);
        $endDate = new DateTime($sprint['end_date']);
        $targetDate = new DateTime($targetDate);

        $totalDays = $startDate->diff($endDate)->days + 1;
        $daysPassed = $startDate->diff($targetDate)->days + 1;

        if ($daysPassed < 0) return $totalPoints;
        if ($daysPassed > $totalDays) return 0;

        $pointsPerDay = $totalPoints / $totalDays;
        return max(0, $totalPoints - ($pointsPerDay * $daysPassed));
    }
}
?>