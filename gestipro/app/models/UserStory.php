<?php
class UserStory {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getUserStoryById($id) {
        return $this->db->fetch("
            SELECT us.*, p.name as project_name, s.name as sprint_name,
                   u.first_name, u.last_name, e.name as epic_name
            FROM user_stories us
            LEFT JOIN projects p ON us.project_id = p.id
            LEFT JOIN sprints s ON us.sprint_id = s.id
            LEFT JOIN users u ON us.assigned_to = u.id
            LEFT JOIN epics e ON us.epic_id = e.id
            WHERE us.id = ?
        ", [$id]);
    }

    public function getUserStoriesBySprint($sprintId) {
        return $this->db->fetchAll("
            SELECT us.*, u.first_name, u.last_name,
                   (SELECT COUNT(*) FROM comments c WHERE c.user_story_id = us.id) as comment_count
            FROM user_stories us
            LEFT JOIN users u ON us.assigned_to = u.id
            WHERE us.sprint_id = ?
            ORDER BY us.priority DESC, us.created_at ASC
        ", [$sprintId]);
    }

    public function getUserStoriesByProject($projectId, $status = null) {
        $where = "us.project_id = ?";
        $params = [$projectId];

        if ($status) {
            $where .= " AND us.status = ?";
            $params[] = $status;
        }

        return $this->db->fetchAll("
            SELECT us.*, s.name as sprint_name, u.first_name, u.last_name, e.name as epic_name
            FROM user_stories us
            LEFT JOIN sprints s ON us.sprint_id = s.id
            LEFT JOIN users u ON us.assigned_to = u.id
            LEFT JOIN epics e ON us.epic_id = e.id
            WHERE $where
            ORDER BY us.priority DESC, us.created_at ASC
        ", $params);
    }

    public function createUserStory($storyData) {
        return $this->db->query("
            INSERT INTO user_stories (project_id, epic_id, title, description, acceptance_criteria, story_points, priority, assigned_to, sprint_id, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $storyData['project_id'],
            $storyData['epic_id'],
            $storyData['title'],
            $storyData['description'],
            $storyData['acceptance_criteria'],
            $storyData['story_points'],
            $storyData['priority'],
            $storyData['assigned_to'],
            $storyData['sprint_id'],
            $storyData['created_by']
        ]);
    }

    public function updateUserStory($id, $storyData) {
        return $this->db->query("
            UPDATE user_stories 
            SET title = ?, description = ?, acceptance_criteria = ?, story_points = ?, 
                priority = ?, status = ?, assigned_to = ?, sprint_id = ?, epic_id = ?
            WHERE id = ?
        ", [
            $storyData['title'],
            $storyData['description'],
            $storyData['acceptance_criteria'],
            $storyData['story_points'],
            $storyData['priority'],
            $storyData['status'],
            $storyData['assigned_to'],
            $storyData['sprint_id'],
            $storyData['epic_id'],
            $id
        ]);
    }

    public function updateStatus($id, $status) {
        return $this->db->query("
            UPDATE user_stories 
            SET status = ?, updated_at = NOW()
            WHERE id = ?
        ", [$status, $id]);
    }

    public function assignToSprint($id, $sprintId) {
        return $this->db->query("
            UPDATE user_stories 
            SET sprint_id = ?, updated_at = NOW()
            WHERE id = ?
        ", [$sprintId, $id]);
    }

    public function getBacklogItems($projectId) {
        return $this->db->fetchAll("
            SELECT us.*, u.first_name, u.last_name, e.name as epic_name
            FROM user_stories us
            LEFT JOIN users u ON us.assigned_to = u.id
            LEFT JOIN epics e ON us.epic_id = e.id
            WHERE us.project_id = ? AND (us.sprint_id IS NULL OR us.sprint_id = '')
            ORDER BY us.priority DESC, us.created_at ASC
        ", [$projectId]);
    }

    public function searchUserStories($searchTerm, $projectId = null) {
        $where = "(us.title LIKE ? OR us.description LIKE ?)";
        $params = ["%$searchTerm%", "%$searchTerm%"];

        if ($projectId) {
            $where .= " AND us.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetchAll("
            SELECT us.*, p.name as project_name, s.name as sprint_name
            FROM user_stories us
            LEFT JOIN projects p ON us.project_id = p.id
            LEFT JOIN sprints s ON us.sprint_id = s.id
            WHERE $where
            ORDER BY us.priority DESC, us.created_at DESC
            LIMIT 10
        ", $params);
    }

    public function getCycleTimeMetrics($projectId) {
        return $this->db->fetchAll("
            SELECT 
                us.story_points,
                DATEDIFF(us.updated_at, us.created_at) as cycle_time,
                us.status,
                us.priority
            FROM user_stories us
            WHERE us.project_id = ? AND us.status = 'done'
            ORDER BY us.updated_at DESC
            LIMIT 50
        ", [$projectId]);
    }
}
?>