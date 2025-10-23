<?php
class Project {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAllProjects($userId = null, $userRole = null) {
        if ($userRole === 'admin' || $userId === null) {
            return $this->db->fetchAll("
                SELECT p.*, 
                       u1.first_name as po_first_name, u1.last_name as po_last_name,
                       u2.first_name as sm_first_name, u2.last_name as sm_last_name
                FROM projects p
                LEFT JOIN users u1 ON p.product_owner_id = u1.id
                LEFT JOIN users u2 ON p.scrum_master_id = u2.id
                ORDER BY p.created_at DESC
            ");
        } else {
            return $this->db->fetchAll("
                SELECT p.*, 
                       u1.first_name as po_first_name, u1.last_name as po_last_name,
                       u2.first_name as sm_first_name, u2.last_name as sm_last_name
                FROM projects p
                LEFT JOIN users u1 ON p.product_owner_id = u1.id
                LEFT JOIN users u2 ON p.scrum_master_id = u2.id
                LEFT JOIN project_teams pt ON p.id = pt.project_id
                WHERE p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR p.created_by = ?
                GROUP BY p.id
                ORDER BY p.created_at DESC
            ", [$userId, $userId, $userId, $userId]);
        }
    }

    public function getProjectById($id) {
        return $this->db->fetch("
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
    }

    public function createProject($projectData) {
        return $this->db->query("
            INSERT INTO projects (name, description, product_owner_id, scrum_master_id, methodology, status, start_date, end_date, budget, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $projectData['name'],
            $projectData['description'],
            $projectData['product_owner_id'],
            $projectData['scrum_master_id'],
            $projectData['methodology'],
            $projectData['status'],
            $projectData['start_date'],
            $projectData['end_date'],
            $projectData['budget'],
            $projectData['created_by']
        ]);
    }

    public function updateProject($id, $projectData) {
        return $this->db->query("
            UPDATE projects 
            SET name = ?, description = ?, product_owner_id = ?, scrum_master_id = ?, 
                methodology = ?, status = ?, start_date = ?, end_date = ?, budget = ?, updated_at = NOW()
            WHERE id = ?
        ", [
            $projectData['name'],
            $projectData['description'],
            $projectData['product_owner_id'],
            $projectData['scrum_master_id'],
            $projectData['methodology'],
            $projectData['status'],
            $projectData['start_date'],
            $projectData['end_date'],
            $projectData['budget'],
            $id
        ]);
    }

    public function getProjectTeam($projectId) {
        return $this->db->fetchAll("
            SELECT u.id, u.first_name, u.last_name, u.role, u.avatar, pt.role as team_role
            FROM project_teams pt
            JOIN users u ON pt.user_id = u.id
            WHERE pt.project_id = ? AND u.is_active = TRUE
            ORDER BY u.first_name, u.last_name
        ", [$projectId]);
    }

    public function addTeamMember($projectId, $userId, $role = 'developer') {
        return $this->db->query("
            INSERT INTO project_teams (project_id, user_id, role)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE role = ?
        ", [$projectId, $userId, $role, $role]);
    }

    public function removeTeamMember($projectId, $userId) {
        return $this->db->query("
            DELETE FROM project_teams 
            WHERE project_id = ? AND user_id = ?
        ", [$projectId, $userId]);
    }

    public function getProjectStats($projectId) {
        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_stories,
                COUNT(CASE WHEN status = 'done' THEN 1 END) as completed_stories,
                COUNT(CASE WHEN status IN ('todo', 'in_progress', 'review') THEN 1 END) as in_progress_stories,
                COUNT(CASE WHEN status = 'backlog' THEN 1 END) as backlog_stories,
                COALESCE(SUM(story_points), 0) as total_points,
                COALESCE(SUM(CASE WHEN status = 'done' THEN story_points ELSE 0 END), 0) as completed_points,
                COUNT(DISTINCT sprint_id) as total_sprints,
                COUNT(DISTINCT assigned_to) as active_team_members
            FROM user_stories 
            WHERE project_id = ?
        ", [$projectId]);
    }

    public function getActiveProjects() {
        return $this->db->fetchAll("
            SELECT p.*, 
                   (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id AND us.status = 'done') as completed_stories,
                   (SELECT COUNT(*) FROM user_stories us WHERE us.project_id = p.id) as total_stories
            FROM projects p
            WHERE p.status = 'active'
            ORDER BY p.created_at DESC
        ");
    }

    public function searchProjects($searchTerm, $userId = null, $userRole = null) {
        if ($userRole === 'admin' || $userId === null) {
            return $this->db->fetchAll("
                SELECT p.* 
                FROM projects p
                WHERE p.name LIKE ? OR p.description LIKE ?
                ORDER BY p.name
                LIMIT 10
            ", ["%$searchTerm%", "%$searchTerm%"]);
        } else {
            return $this->db->fetchAll("
                SELECT p.* 
                FROM projects p
                LEFT JOIN project_teams pt ON p.id = pt.project_id
                WHERE (p.name LIKE ? OR p.description LIKE ?)
                AND (p.product_owner_id = ? OR p.scrum_master_id = ? OR pt.user_id = ? OR p.created_by = ?)
                GROUP BY p.id
                ORDER BY p.name
                LIMIT 10
            ", ["%$searchTerm%", "%$searchTerm%", $userId, $userId, $userId, $userId]);
        }
    }
}
?>