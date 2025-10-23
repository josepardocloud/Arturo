<?php
class Stakeholder {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getStakeholderById($id) {
        return $this->db->fetch("
            SELECT s.*, p.name as project_name, u.first_name as created_by_first, u.last_name as created_by_last
            FROM stakeholders s
            JOIN projects p ON s.project_id = p.id
            LEFT JOIN users u ON s.created_by = u.id
            WHERE s.id = ?
        ", [$id]);
    }

    public function getStakeholdersByProject($projectId) {
        return $this->db->fetchAll("
            SELECT s.*, u.first_name as created_by_first, u.last_name as created_by_last
            FROM stakeholders s
            LEFT JOIN users u ON s.created_by = u.id
            WHERE s.project_id = ?
            ORDER BY s.power_level DESC, s.interest_level DESC
        ", [$projectId]);
    }

    public function createStakeholder($stakeholderData) {
        return $this->db->query("
            INSERT INTO stakeholders (project_id, name, email, phone, role, power_level, interest_level, communication_frequency, notes, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $stakeholderData['project_id'],
            $stakeholderData['name'],
            $stakeholderData['email'],
            $stakeholderData['phone'],
            $stakeholderData['role'],
            $stakeholderData['power_level'],
            $stakeholderData['interest_level'],
            $stakeholderData['communication_frequency'],
            $stakeholderData['notes'],
            $stakeholderData['created_by']
        ]);
    }

    public function updateStakeholder($id, $stakeholderData) {
        return $this->db->query("
            UPDATE stakeholders 
            SET name = ?, email = ?, phone = ?, role = ?, power_level = ?, interest_level = ?, 
                communication_frequency = ?, notes = ?
            WHERE id = ?
        ", [
            $stakeholderData['name'],
            $stakeholderData['email'],
            $stakeholderData['phone'],
            $stakeholderData['role'],
            $stakeholderData['power_level'],
            $stakeholderData['interest_level'],
            $stakeholderData['communication_frequency'],
            $stakeholderData['notes'],
            $id
        ]);
    }

    public function getStakeholderMatrix($projectId = null) {
        $where = "1=1";
        $params = [];

        if ($projectId) {
            $where = "s.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetchAll("
            SELECT 
                s.power_level,
                s.interest_level,
                COUNT(*) as count,
                GROUP_CONCAT(s.name SEPARATOR '||') as names,
                GROUP_CONCAT(s.role SEPARATOR '||') as roles
            FROM stakeholders s
            WHERE $where
            GROUP BY s.power_level, s.interest_level
            ORDER BY s.power_level DESC, s.interest_level DESC
        ", $params);
    }

    public function getStakeholderStats($projectId = null) {
        $where = "1=1";
        $params = [];

        if ($projectId) {
            $where = "s.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_stakeholders,
                COUNT(CASE WHEN power_level >= 4 THEN 1 END) as high_power,
                COUNT(CASE WHEN interest_level >= 4 THEN 1 END) as high_interest,
                COUNT(CASE WHEN role = 'sponsor' THEN 1 END) as sponsors,
                COUNT(CASE WHEN role = 'client' THEN 1 END) as clients,
                COUNT(CASE WHEN role = 'end_user' THEN 1 END) as end_users,
                COUNT(CASE WHEN role = 'other' THEN 1 END) as others
            FROM stakeholders s
            WHERE $where
        ", $params);
    }
}
?>