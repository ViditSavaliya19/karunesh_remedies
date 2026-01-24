<?php
/**
 * Mail configuration for contact forms
 * Toggle test mode and (optionally) enable SMTP.
 */

return [
    // When true, all contact form emails go to this address
    'test_mode' => true,
    'test_recipient' => 'vdsavaliya19@gmail.com',

    // Default production recipient when test_mode is false
    'production_recipient' => 'info@karuneshremedies.com',

    // Optional SMTP settings (use with PHPMailer)
    'smtp' => [
        'enabled' => false,          // set true to send via SMTP
        'host' => 'smtp.gmail.com',
        'port' => 587,
        'secure' => 'tls',           // 'tls' or 'ssl'
        'username' => '',            // e.g., your SMTP username or full email
        'password' => '',            // SMTP password or app password
        'from' => 'info@karuneshremedies.com',
        'from_name' => 'Karunesh Remedies Website',
    ],
];
