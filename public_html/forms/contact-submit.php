<?php
/**
 * Contact Form Submission Handler
 */

// Enable error reporting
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
    redirect('?page=contact-us');
}

// Sanitize and validate inputs
$name = sanitize($_POST['name'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$phone = sanitize($_POST['phone'] ?? '');
$company = sanitize($_POST['company'] ?? '');
$subject = sanitize($_POST['subject'] ?? '');
$message = sanitize($_POST['message'] ?? '');

// Validation
$errors = [];

if (empty($name)) $errors[] = 'Name is required';
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required';
if (empty($subject)) $errors[] = 'Subject is required';
if (empty($message)) $errors[] = 'Message is required';

if (!empty($errors)) {
    $_SESSION['error'] = implode(', ', $errors);
    redirect('?page=contact-us');
}

// Prepare email
$to = 'info@karuneshremedies.in';
$email_subject = "Contact Form Submission: " . $subject;

$email_body = "
Contact Form Submission
=======================

Name: $name
Email: $email
Phone: $phone
Company: $company
Subject: $subject

Message:
$message

---
This email was sent from the contact form on Karunesh Remedies website.
";

// Send email
$headers = "From: $email\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

$mail_sent = mail($to, $email_subject, $email_body, $headers);

if ($mail_sent) {
    $_SESSION['success'] = 'Thank you! Your message has been sent successfully. We will get back to you soon.';
} else {
    $_SESSION['error'] = 'Failed to send message. Please try again later.';
}

redirect('?page=contact-us');
?>
