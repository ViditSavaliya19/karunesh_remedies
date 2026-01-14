<?php
/**
 * Admin Logout
 */

require_once __DIR__ . '/includes/auth.php';

if (isAdminLoggedIn()) {
    $username = $_SESSION['admin_username'];
    logAdminActivity('LOGOUT', 'User logged out');
    
    session_destroy();
}

header('Location: ' . ADMIN_BASE_URL . '/login.php');
exit();

?>
