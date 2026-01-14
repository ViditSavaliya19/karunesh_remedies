<?php
/**
 * Admin Configuration
 */

// Include authentication
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/admin-functions.php';

// Check if user is logged in
requireAdminLogin();

// Security headers
header("X-Content-Type-Options: nosniff");
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains");

// Escaping function
function esc($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

?>
