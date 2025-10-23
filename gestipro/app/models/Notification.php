<?php
class Notification {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getNotificationById($id) {
        return $this->db->fetch("
            SELECT n.*, u.first_name, u.last_name
            FROM notifications n
            LEFT JOIN users u ON n.user_id = u.id
            WHERE n.id = ?
        ", [$id]);
    }

    public function getUserNotifications($userId, $limit = null, $unreadOnly = false) {
        $where = "n.user_id = ?";
        $params = [$userId];

        if ($unreadOnly) {
            $where .= " AND n.is_read = FALSE";
        }

        $sql = "
            SELECT n.*
            FROM notifications n
            WHERE $where
            ORDER BY n.created_at DESC
        ";

        if ($limit) {
            $sql .= " LIMIT ?";
            $params[] = $limit;
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function createNotification($notificationData) {
        return $this->db->query("
            INSERT INTO notifications (user_id, title, message, type, related_entity_type, related_entity_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ", [
            $notificationData['user_id'],
            $notificationData['title'],
            $notificationData['message'],
            $notificationData['type'],
            $notificationData['related_entity_type'],
            $notificationData['related_entity_id']
        ]);
    }

    public function markAsRead($id) {
        return $this->db->query("
            UPDATE notifications 
            SET is_read = TRUE 
            WHERE id = ?
        ", [$id]);
    }

    public function markAllAsRead($userId) {
        return $this->db->query("
            UPDATE notifications 
            SET is_read = TRUE 
            WHERE user_id = ? AND is_read = FALSE
        ", [$userId]);
    }

    public function deleteNotification($id) {
        return $this->db->query("DELETE FROM notifications WHERE id = ?", [$id]);
    }

    public function getUnreadCount($userId) {
        $result = $this->db->fetch("
            SELECT COUNT(*) as count 
            FROM notifications 
            WHERE user_id = ? AND is_read = FALSE
        ", [$userId]);

        return $result['count'] ?? 0;
    }

    public function createBulkNotifications($userIds, $notificationData) {
        $values = [];
        $params = [];

        foreach ($userIds as $userId) {
            $values[] = "(?, ?, ?, ?, ?, ?)";
            $params = array_merge($params, [
                $userId,
                $notificationData['title'],
                $notificationData['message'],
                $notificationData['type'],
                $notificationData['related_entity_type'] ?? null,
                $notificationData['related_entity_id'] ?? null
            ]);
        }

        $sql = "INSERT INTO notifications (user_id, title, message, type, related_entity_type, related_entity_id) VALUES " . implode(', ', $values);
        
        return $this->db->query($sql, $params);
    }

    public function getNotificationStats($userId) {
        return $this->db->fetch("
            SELECT 
                COUNT(*) as total_notifications,
                COUNT(CASE WHEN is_read = FALSE THEN 1 END) as unread_notifications,
                COUNT(CASE WHEN type = 'assignment' THEN 1 END) as assignment_notifications,
                COUNT(CASE WHEN type = 'status_change' THEN 1 END) as status_notifications,
                COUNT(CASE WHEN type = 'impediment' THEN 1 END) as impediment_notifications,
                COUNT(CASE WHEN type = 'risk' THEN 1 END) as risk_notifications,
                COUNT(CASE WHEN type = 'general' THEN 1 END) as general_notifications
            FROM notifications 
            WHERE user_id = ?
        ", [$userId]);
    }

    public function cleanupOldNotifications($days = 30) {
        return $this->db->query("
            DELETE FROM notifications 
            WHERE created_at < DATE_SUB(NOW(), INTERVAL ? DAY)
        ", [$days]);
    }
}
?>