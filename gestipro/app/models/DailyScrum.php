<?php
class DailyScrum {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getDailyScrumById($id) {
        return $this->db->fetch("
            SELECT ds.*, u.first_name, u.last_name, s.name as sprint_name, p.name as project_name
            FROM daily_scrums ds
            JOIN users u ON ds.user_id = u.id
            JOIN sprints s ON ds.sprint_id = s.id
            JOIN projects p ON s.project_id = p.id
            WHERE ds.id = ?
        ", [$id]);
    }

    public function getDailyScrumsBySprint($sprintId, $date = null) {
        $where = "ds.sprint_id = ?";
        $params = [$sprintId];

        if ($date) {
            $where .= " AND ds.date = ?";
            $params[] = $date;
        }

        return $this->db->fetchAll("
            SELECT ds.*, u.first_name, u.last_name, u.role
            FROM daily_scrums ds
            JOIN users u ON ds.user_id = u.id
            WHERE $where
            ORDER BY ds.date DESC, u.first_name ASC
        ", $params);
    }

    public function getUserDailyScrums($userId, $sprintId) {
        return $this->db->fetchAll("
            SELECT ds.*, s.name as sprint_name
            FROM daily_scrums ds
            JOIN sprints s ON ds.sprint_id = s.id
            WHERE ds.user_id = ? AND ds.sprint_id = ?
            ORDER BY ds.date DESC
        ", [$userId, $sprintId]);
    }

    public function createDailyScrum($scrumData) {
        // Check if daily scrum already exists for this user and date
        $existing = $this->db->fetch("
            SELECT id FROM daily_scrums 
            WHERE user_id = ? AND sprint_id = ? AND date = ?
        ", [$scrumData['user_id'], $scrumData['sprint_id'], $scrumData['date']]);

        if ($existing) {
            // Update existing daily scrum
            return $this->db->query("
                UPDATE daily_scrums 
                SET yesterday_work = ?, today_work = ?, impediments = ?
                WHERE id = ?
            ", [
                $scrumData['yesterday_work'],
                $scrumData['today_work'],
                $scrumData['impediments'],
                $existing['id']
            ]);
        } else {
            // Create new daily scrum
            return $this->db->query("
                INSERT INTO daily_scrums (sprint_id, user_id, date, yesterday_work, today_work, impediments)
                VALUES (?, ?, ?, ?, ?, ?)
            ", [
                $scrumData['sprint_id'],
                $scrumData['user_id'],
                $scrumData['date'],
                $scrumData['yesterday_work'],
                $scrumData['today_work'],
                $scrumData['impediments']
            ]);
        }
    }

    public function getSprintAttendance($sprintId) {
        return $this->db->fetchAll("
            SELECT 
                u.id,
                u.first_name,
                u.last_name,
                COUNT(DISTINCT ds.date) as days_present,
                (SELECT COUNT(DISTINCT date) FROM daily_scrums WHERE sprint_id = ?) as total_days
            FROM project_teams pt
            JOIN users u ON pt.user_id = u.id
            LEFT JOIN daily_scrums ds ON u.id = ds.user_id AND ds.sprint_id = ?
            WHERE pt.project_id = (SELECT project_id FROM sprints WHERE id = ?)
            GROUP BY u.id, u.first_name, u.last_name
            ORDER BY u.first_name, u.last_name
        ", [$sprintId, $sprintId, $sprintId]);
    }

    public function getImpedimentsBySprint($sprintId) {
        return $this->db->fetchAll("
            SELECT DISTINCT ds.impediments, ds.date, u.first_name, u.last_name
            FROM daily_scrums ds
            JOIN users u ON ds.user_id = u.id
            WHERE ds.sprint_id = ? AND ds.impediments IS NOT NULL AND ds.impediments != ''
            ORDER BY ds.date DESC
        ", [$sprintId]);
    }

    public function getDailyScrumStats($sprintId) {
        return $this->db->fetch("
            SELECT 
                COUNT(DISTINCT date) as total_days,
                COUNT(DISTINCT user_id) as unique_participants,
                COUNT(*) as total_entries,
                MIN(date) as first_date,
                MAX(date) as last_date
            FROM daily_scrums 
            WHERE sprint_id = ?
        ", [$sprintId]);
    }
}
?>