<?php
class Audit {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function logAction($actionData) {
        return $this->db->query("
            INSERT INTO audit_logs (user_id, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ", [
            $actionData['user_id'],
            $actionData['action'],
            $actionData['entity_type'],
            $actionData['entity_id'],
            $actionData['old_values'] ? json_encode($actionData['old_values']) : null,
            $actionData['new_values'] ? json_encode($actionData['new_values']) : null,
            $actionData['ip_address'],
            $actionData['user_agent']
        ]);
    }

    public function getAuditLogs($filters = [], $limit = 50, $offset = 0) {
        $where = "1=1";
        $params = [];

        if (!empty($filters['user_id'])) {
            $where .= " AND al.user_id = ?";
            $params[] = $filters['user_id'];
        }

        if (!empty($filters['entity_type'])) {
            $where .= " AND al.entity_type = ?";
            $params[] = $filters['entity_type'];
        }

        if (!empty($filters['entity_id'])) {
            $where .= " AND al.entity_id = ?";
            $params[] = $filters['entity_id'];
        }

        if (!empty($filters['action'])) {
            $where .= " AND al.action = ?";
            $params[] = $filters['action'];
        }

        if (!empty($filters['start_date'])) {
            $where .= " AND DATE(al.created_at) >= ?";
            $params[] = $filters['start_date'];
        }

        if (!empty($filters['end_date'])) {
            $where .= " AND DATE(al.created_at) <= ?";
            $params[] = $filters['end_date'];
        }

        $params[] = $limit;
        $params[] = $offset;

        return $this->db->fetchAll("
            SELECT al.*, u.first_name, u.last_name, u.username
            FROM audit_logs al
            LEFT JOIN users u ON al.user_id = u.id
            WHERE $where
            ORDER BY al.created_at DESC
            LIMIT ? OFFSET ?
        ", $params);
    }

    public function getAuditStats($days = 30) {
        return $this->db->fetchAll("
            SELECT 
                entity_type,
                action,
                COUNT(*) as count
            FROM audit_logs
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            GROUP BY entity_type, action
            ORDER BY count DESC
        ", [$days]);
    }

    public function getUserActivity($userId, $days = 30) {
        return $this->db->fetchAll("
            SELECT 
                DATE(created_at) as date,
                COUNT(*) as actions,
                GROUP_CONCAT(DISTINCT action SEPARATOR ', ') as activities
            FROM audit_logs
            WHERE user_id = ? AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
            GROUP BY DATE(created_at)
            ORDER BY date DESC
        ", [$userId, $days]);
    }

    public function cleanupOldLogs($retentionDays = 730) { // 2 years default
        return $this->db->query("
            DELETE FROM audit_logs 
            WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)
        ", [$retentionDays]);
    }

    public function getEntityHistory($entityType, $entityId) {
        return $this->db->fetchAll("
            SELECT al.*, u.first_name, u.last_name, u.username
            FROM audit_logs al
            LEFT JOIN users u ON al.user_id = u.id
            WHERE al.entity_type = ? AND al.entity_id = ?
            ORDER BY al.created_at DESC
        ", [$entityType, $entityId]);
    }
}
?>