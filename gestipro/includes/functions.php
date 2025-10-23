<?php
// Funciones globales del sistema

function redirect($url) {
    header("Location: $url");
    exit;
}

function isAjax() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? null;
}

function hasPermission($requiredRole) {
    $userRole = getCurrentUserRole();
    
    if (!$userRole) return false;
    
    $hierarchy = [
        'admin' => 5,
        'project_manager' => 4,
        'product_owner' => 3,
        'scrum_master' => 3,
        'developer' => 2,
        'tester' => 1
    ];
    
    $requiredLevel = $hierarchy[$requiredRole] ?? 0;
    $userLevel = $hierarchy[$userRole] ?? 0;
    
    return $userLevel >= $requiredLevel;
}

function formatStoryPoints($points) {
    if ($points === null) return '?';
    
    $fibonacci = [1, 2, 3, 5, 8, 13, 21, 34, 55, 89];
    if (in_array($points, $fibonacci)) {
        return $points;
    }
    
    // Encontrar el valor Fibonacci más cercano
    $closest = null;
    foreach ($fibonacci as $fib) {
        if ($closest === null || abs($points - $fib) < abs($points - $closest)) {
            $closest = $fib;
        }
    }
    
    return $closest;
}

function getRiskLevel($exposure) {
    if ($exposure >= 16) return ['label' => 'Crítico', 'color' => 'danger'];
    if ($exposure >= 12) return ['label' => 'Alto', 'color' => 'warning'];
    if ($exposure >= 8) return ['label' => 'Medio', 'color' => 'info'];
    return ['label' => 'Bajo', 'color' => 'success'];
}

function getPriorityBadge($priority) {
    $badges = [
        'high' => ['class' => 'danger', 'text' => 'Alta'],
        'medium' => ['class' => 'warning', 'text' => 'Media'],
        'low' => ['class' => 'info', 'text' => 'Baja']
    ];
    
    $badge = $badges[$priority] ?? $badges['medium'];
    return "<span class='badge bg-{$badge['class']}'>{$badge['text']}</span>";
}

function logAction($action, $entityType, $entityId, $oldValues = null, $newValues = null) {
    $db = new Database();
    
    $db->query("
        INSERT INTO audit_logs (user_id, action, entity_type, entity_id, old_values, new_values, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ", [
        getCurrentUserId(),
        $action,
        $entityType,
        $entityId,
        $oldValues ? json_encode($oldValues) : null,
        $newValues ? json_encode($newValues) : null,
        $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
    ]);
}

function sendNotification($userId, $title, $message, $type = 'general', $relatedEntityType = null, $relatedEntityId = null) {
    $db = new Database();
    
    return $db->query("
        INSERT INTO notifications (user_id, title, message, type, related_entity_type, related_entity_id)
        VALUES (?, ?, ?, ?, ?, ?)
    ", [$userId, $title, $message, $type, $relatedEntityType, $relatedEntityId]);
}

function getUnreadNotificationsCount($userId) {
    $db = new Database();
    
    $result = $db->fetch("
        SELECT COUNT(*) as count 
        FROM notifications 
        WHERE user_id = ? AND is_read = FALSE
    ", [$userId]);
    
    return $result['count'] ?? 0;
}
?>