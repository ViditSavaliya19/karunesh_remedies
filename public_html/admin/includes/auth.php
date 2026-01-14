<?php
/**
 * Admin Authentication & Security Functions
 */

session_start();

// Define admin base URL
define('ADMIN_BASE_URL', 'https://' . $_SERVER['HTTP_HOST'] . '/admin');

/**
 * Check if user is logged in
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_user_id']) && isset($_SESSION['admin_username']);
}

/**
 * Redirect to login if not authenticated
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ' . ADMIN_BASE_URL . '/login.php');
        exit();
    }
}

/**
 * Get current admin user info
 */
function getCurrentAdminUser() {
    if (isAdminLoggedIn()) {
        return [
            'id' => $_SESSION['admin_user_id'],
            'username' => $_SESSION['admin_username'],
            'role' => $_SESSION['admin_role'] ?? 'Editor'
        ];
    }
    return null;
}

/**
 * Check user role permission
 */
function hasAdminRole($required_role = 'Admin') {
    $user = getCurrentAdminUser();
    if (!$user) return false;
    
    $role_hierarchy = ['Viewer' => 1, 'Editor' => 2, 'Admin' => 3];
    return ($role_hierarchy[$user['role']] ?? 0) >= ($role_hierarchy[$required_role] ?? 0);
}

/**
 * Hash password
 */
function hashAdminPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 11]);
}

/**
 * Verify password
 */
function verifyAdminPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Generate admin CSRF token
 */
function generateAdminCSRFToken() {
    if (empty($_SESSION['admin_csrf_token'])) {
        $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['admin_csrf_token'];
}

/**
 * Verify admin CSRF token
 */
function verifyAdminCSRFToken($token) {
    return isset($_SESSION['admin_csrf_token']) && hash_equals($_SESSION['admin_csrf_token'], $token);
}

/**
 * Sanitize admin input
 */
function sanitizeAdmin($input) {
    return trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8'));
}

/**
 * Log admin activity
 */
function logAdminActivity($action, $details = '') {
    $user = getCurrentAdminUser();
    if (!$user) return false;
    
    $log_entry = date('Y-m-d H:i:s') . " | User: {$user['username']} | Action: {$action} | Details: {$details}\n";
    $log_file = __DIR__ . '/../admin-activity.log';
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

/**
 * Mock database functions (without actual database)
 * In production, replace these with real database calls
 */

// Store admin credentials in a simple file (replace with database)
function getAdminUser($username) {
    // In production, query database
    // For demo, return hardcoded values
    $demo_admin = [
        'id' => 1,
        'username' => 'admin',
        'password' => '$2y$11$XeqhMPWJT9zSdVdw8p7Qx.K0O9B6Zt0J0K9B6Zt0J0K9B6Zt0J0K',  // password: admin123
        'role' => 'Admin',
        'email' => 'admin@karuneshremedies.in'
    ];
    
    if ($username === $demo_admin['username']) {
        return $demo_admin;
    }
    return null;
}

/**
 * Get all admin users
 */
function getAllAdminUsers() {
    return [
        [
            'id' => 1,
            'username' => 'admin',
            'email' => 'admin@karuneshremedies.in',
            'role' => 'Admin',
            'created' => '2024-12-01'
        ]
    ];
}

/**
 * Log admin login
 */
function logAdminLogin($username, $success = true) {
    $status = $success ? 'SUCCESS' : 'FAILED';
    $log_entry = date('Y-m-d H:i:s') . " | Login {$status}: {$username} | IP: {$_SERVER['REMOTE_ADDR']}\n";
    $log_file = __DIR__ . '/../admin-login.log';
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

?>
