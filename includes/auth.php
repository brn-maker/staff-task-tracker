<?php
// Authentication functions

// Start secure session
function startSecureSession() {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
        ini_set('session.cookie_samesite', 'Lax');
        session_start();
    }
}

// Check if user is logged in
function isLoggedIn() {
    startSecureSession();
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Get current logged-in user info
function getCurrentUser() {
    startSecureSession();
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getConnection();
    $stmt = $conn->prepare('SELECT id, name, email, role FROM users WHERE id = :id');
    $stmt->execute([':id' => $_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        session_destroy();
        return null;
    }
    
    return $user;
}

// Check if user is admin
function isAdmin() {
    startSecureSession();
    return isLoggedIn() && $_SESSION['user_role'] === 'admin';
}

// Check if user is staff
function isStaff() {
    startSecureSession();
    return isLoggedIn() && $_SESSION['user_role'] === 'staff';
}

// Require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

// Require admin role
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        http_response_code(403);
        die('Access denied. Admin role required.');
    }
}

// Require staff role
function requireStaff() {
    requireLogin();
    if (!isStaff()) {
        http_response_code(403);
        die('Access denied. Staff role required.');
    }
}

// Login user
function loginUser($email, $password) {
    $conn = getConnection();
    
    try {
        $stmt = $conn->prepare('SELECT id, password_hash, role FROM users WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        
        // Regenerate session ID to prevent fixation attacks
        startSecureSession();
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['login_time'] = time();
        
        return true;
    } catch (Exception $e) {
        logError('Login error: ' . $e->getMessage());
        return false;
    }
}

// Logout user
function logoutUser() {
    startSecureSession();
    session_destroy();
}

// Check session timeout
function checkSessionTimeout() {
    startSecureSession();
    
    if (!isLoggedIn()) {
        return;
    }
    
    $lastActivity = $_SESSION['login_time'] ?? time();
    
    if (time() - $lastActivity > SESSION_TIMEOUT) {
        logoutUser();
        header('Location: /login.php?expired=1');
        exit;
    }
    
    $_SESSION['login_time'] = time();
}

// CSRF token generation
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// CSRF token validation
function validateCSRFToken($token) {
    startSecureSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Get all staff users (for dropdowns)
function getStaffUsers() {
    $conn = getConnection();
    $stmt = $conn->prepare('SELECT id, name FROM users WHERE role = :role ORDER BY name ASC');
    $stmt->execute([':role' => 'staff']);
    return $stmt->fetchAll();
}
