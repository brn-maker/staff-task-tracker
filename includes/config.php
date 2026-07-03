<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'staff_task_tracker');

// Error handling
define('LOG_DIR', __DIR__ . '/../logs');
define('DEBUG', false);

// Session config
define('SESSION_TIMEOUT', 3600); // 1 hour

// File upload config
define('UPLOAD_DIR', __DIR__ . '/../uploads');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_EXTENSIONS', ['pdf', 'jpg', 'png', 'jpeg']);

// Ensure log directory exists
if (!is_dir(LOG_DIR)) {
    mkdir(LOG_DIR, 0755, true);
}

// Create PDO connection
function getConnection() {
    static $conn = null;
    
    if ($conn === null) {
        try {
            $conn = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            logError('Database connection failed: ' . $e->getMessage());
            die('Database connection failed. Please try again later.');
        }
    }
    
    return $conn;
}

// Error logging function
function logError($message) {
    $timestamp = date('Y-m-d H:i:s');
    $logFile = LOG_DIR . '/error.log';
    $logMessage = "[$timestamp] $message\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
    
    if (DEBUG) {
        error_log($logMessage);
    }
}

// Safe JSON response
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

// Success response helper
function success($message, $data = []) {
    return array_merge(['success' => true, 'message' => $message], $data);
}

// Error response helper
function error($message) {
    return ['success' => false, 'message' => $message];
}
