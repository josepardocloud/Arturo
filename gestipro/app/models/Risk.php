<?php
class Risk {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getRiskById($id) {
        return $this->db->fetch("
            SELECT r.*, p.name as project_name, u.first_name, u.last_name
            FROM risks r
            JOIN projects p ON r.project_id = p.id
            LEFT JOIN users u ON r.assigned_to = u.id
            WHERE r.id = ?
        ", [$id]);
    }

    public function getRisksByProject($projectId, $status = null) {
        $where = "r.project_id = ?";
        $params = [$projectId];

        if ($status) {
            $where .= " AND r.status = ?";
            $params[] = $status;
        }

        return $this->db->fetchAll("
            SELECT r.*, u.first_name, u.last_name
            FROM risks r
            LEFT JOIN users u ON r.assigned_to = u.id
            WHERE $where
            ORDER BY r.exposure DESC, r.created_at DESC
        ", $params);
    }

    public function createRisk($riskData) {
        return $this->db->query("
            INSERT INTO risks (project_id, title, description, category, probability, impact, strategy, assigned_to, created_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $riskData['project_id'],
            $riskData['title'],
            $riskData['description'],
            $riskData['category'],
            $riskData['probability'],
            $riskData['impact'],
            $riskData['strategy'],
            $riskData['assigned_to'],
            $riskData['created_by']
        ]);
    }

    public function updateRisk($id, $riskData) {
        return $this->db->query("
            UPDATE risks 
            SET title = ?, description = ?, category = ?, probability = ?, impact = ?, 
                strategy = ?, assigned_to = ?, status = ?, updated_at = NOW()
            WHERE id = ?
        ", [
            $riskData['title'],
            $riskData['description'],
            $riskData['category'],
            $riskData['probability'],
            $riskData['impact'],
            $riskData['strategy'],
            $riskData['assigned_to'],
            $riskData['status'],
            $id
        ]);
    }

    public function getRiskMatrix($projectId = null) {
        $where = "1=1";
        $params = [];

        if ($projectId) {
            $where = "r.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetchAll("
            SELECT 
                r.probability,
                r.impact,
                r.exposure,
                COUNT(*) as count,
                GROUP_CONCAT(r.title SEPARATOR '||') as titles
            FROM risks r
            WHERE $where AND r.status = 'open'
            GROUP BY r.probability, r.impact
            ORDER BY r.probability DESC, r.impact DESC
        ", $params);
    }

    public function getCriticalRisks($exposureThreshold = 12) {
        return $this->db->fetchAll("
            SELECT r.*, p.name as project_name, u.first_name, u.last_name
            FROM risks r
            JOIN projects p ON r.project_id = p.id
            LEFT JOIN users u ON r.assigned_to = u.id
            WHERE r.exposure >= ? AND r.status = 'open'
            ORDER BY r.exposure DESC, r.created_at DESC
        ", [$exposureThreshold]);
    }

    public function getRiskStats($projectId = null) {
        $where = "1=1";
        $params = [];

        if ($projectId) {
            $where = "r.project_id = ?";
            $params[] = $projectId;
        }

        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_risks,
                COUNT(CASE WHEN exposure >= 16 THEN 1 END) as critical_risks,
                COUNT(CASE WHEN exposure BETWEEN 12 AND 15 THEN 1 END) as high_risks,
                COUNT(CASE WHEN exposure BETWEEN 8 AND 11 THEN 1 END) as medium_risks,
                COUNT(CASE WHEN exposure <= 7 THEN 1 END) as low_risks,
                COUNT(CASE WHEN status = 'open' THEN 1 END) as open_risks,
                COUNT(CASE WHEN status = 'monitoring' THEN 1 END) as monitoring_risks,
                COUNT(CASE WHEN status = 'closed' THEN 1 END) as closed_risks
            FROM risks r
            WHERE $where
        ", $params);
    }
}
?>