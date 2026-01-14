<?php
/**
 * Admin Panel Index Router
 * Redirects to dashboard if logged in, login page otherwise
 */

require_once __DIR__ . '/includes/auth.php';

if (isAdminLoggedIn()) {
    header('Location: ' . ADMIN_BASE_URL . '/dashboard.php');
} else {
    header('Location: ' . ADMIN_BASE_URL . '/login.php');
}
exit();

?>
