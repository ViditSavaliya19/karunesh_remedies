<?php
/**
 * Newsletter Subscription Handler
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);

session_start();
require_once '../includes/functions.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit();
}

// Verify CSRF token
if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
    $_SESSION['error'] = 'Security verification failed. Please try again.';
    redirect('?page=blog');
}

// Validate email
$email = sanitize($_POST['email'] ?? '');

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Please enter a valid email address.';
    redirect('?page=blog');
}

// TODO: Save email to database or email service
// For now, just send a confirmation email

$subject = "Welcome to Karunesh Remedies Newsletter";
$body = "
Thank you for subscribing to our newsletter!

You will now receive the latest updates about pharmaceutical industry news, 
product launches, and company announcements.

If you wish to unsubscribe, please reply to this email.

Best regards,
Karunesh Remedies Team
";

$headers = "From: noreply@karuneshremedies.in\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$mail_sent = mail($email, $subject, $body, $headers);

if ($mail_sent) {
    $_SESSION['success'] = 'Thank you! You have been added to our newsletter.';
} else {
    $_SESSION['error'] = 'Subscription failed. Please try again later.';
}

redirect('?page=blog');
?>
