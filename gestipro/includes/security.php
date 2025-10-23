<?php
// Funciones de seguridad

function sanitizeInput($data) {
    if (is_array($data)) {
        return array_map('sanitizeInput', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    
    return $data;
}

function validateCsrfToken() {
    $token = $_POST['csrf_token'] ?? '';
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    
    if (empty($token) || $token !== $sessionToken) {
        http_response_code(403);
        die('Token CSRF inválido');
    }
}

function generateCsrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    
    return $_SESSION['csrf_token'];
}

function validateFileUpload($file, $allowedTypes = null, $maxSize = null) {
    $allowedTypes = $allowedTypes ?: ALLOWED_FILE_TYPES;
    $maxSize = $maxSize ?: UPLOAD_MAX_SIZE;
    
    // Verificar errores de upload
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Error en la carga del archivo'];
    }
    
    // Verificar tamaño
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'El archivo excede el tamaño máximo permitido'];
    }
    
    // Verificar tipo de archivo
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipo de archivo no permitido'];
    }
    
    // Verificar tipo MIME real
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowedMimeTypes = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'pdf' => 'application/pdf',
        'doc' => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls' => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
    ];
    
    if (isset($allowedMimeTypes[$fileExtension]) && $allowedMimeTypes[$fileExtension] !== $mimeType) {
        return ['success' => false, 'message' => 'El tipo MIME del archivo no coincide con su extensión'];
    }
    
    return ['success' => true];
}

function rateLimit($key, $maxAttempts = 5, $timeWindow = 900) { // 15 minutos
    $sessionKey = "rate_limit_$key";
    
    $now = time();
    $attempts = $_SESSION[$sessionKey] ?? [];
    
    // Limpiar intentos antiguos
    $attempts = array_filter($attempts, function($timestamp) use ($now, $timeWindow) {
        return ($now - $timestamp) < $timeWindow;
    });
    
    // Verificar si se excedió el límite
    if (count($attempts) >= $maxAttempts) {
        return false;
    }
    
    // Registrar nuevo intento
    $attempts[] = $now;
    $_SESSION[$sessionKey] = $attempts;
    
    return true;
}

function generatePasswordResetToken() {
    return bin2hex(random_bytes(32));
}

function validatePasswordStrength($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = "La contraseña debe tener al menos 8 caracteres";
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "La contraseña debe contener al menos una letra mayúscula";
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "La contraseña debe contener al menos una letra minúscula";
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "La contraseña debe contener al menos un número";
    }
    
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = "La contraseña debe contener al menos un carácter especial";
    }
    
    return $errors;
}

function encryptSensitiveData($data) {
    $key = openssl_digest(JWT_SECRET, 'SHA256', true);
    $iv = openssl_random_pseudo_bytes(16);
    $encrypted = openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
    return base64_encode($iv . $encrypted);
}

function decryptSensitiveData($data) {
    $data = base64_decode($data);
    $key = openssl_digest(JWT_SECRET, 'SHA256', true);
    $iv = substr($data, 0, 16);
    $encrypted = substr($data, 16);
    return openssl_decrypt($encrypted, 'AES-256-CBC', $key, 0, $iv);
}
?>