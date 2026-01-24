# SMTP Setup Guide

This guide shows how to send emails from the website using SMTP (recommended for reliable delivery), how to route test messages, and how to go live.

## Overview
- Form handler: `public_html/forms/contact-submit.php`
- Config file: `public_html/includes/mail-config.php`
- Test routing: When `test_mode` is true, all form emails go to the test recipient.
- SMTP: If `smtp.enabled` is true and PHPMailer is installed, the site sends via SMTP; otherwise it falls back to PHP `mail()`.

## Prerequisites
- A working mailbox (e.g., `info@karuneshremedies.com`) on Gmail/Google Workspace, your hosting (cPanel), or a transactional provider (SendGrid/Brevo/Mailgun).
- Access to your domain/DNS if you plan to add SPF/DKIM (recommended).

## Option A: Gmail / Google Workspace
1. Turn on Two‑Step Verification for your Google account.
2. Create an App Password:
   - Visit: https://myaccount.google.com/security
   - Two‑Step Verification → App passwords → Create new
   - App: “Mail”, Device: “Other” (e.g., Website SMTP) → Copy the 16‑char password
3. SMTP settings:
   - Host: `smtp.gmail.com`
   - Port: `587`
   - Encryption: `tls`
   - Username: full email (e.g., `info@karuneshremedies.com`)
   - Password: the App Password from step 2
4. Use the same email for the `from` address.

## Option B: cPanel / Hosting Provider Mailbox
1. cPanel → Email Accounts → Create/manage your mailbox.
2. Click “Connect Devices” (or similar) to view manual SMTP settings.
3. Typical settings:
   - SMTP Host: `mail.yourdomain.com` (or the exact host shown)
   - Port: `465` (SSL) or `587` (TLS)
   - Encryption: `ssl` or `tls`
   - Username: full email address
   - Password: the mailbox password you created

## Option C: Transactional Email Service (SendGrid / Brevo / Mailgun)
1. Create an SMTP key/API key in the provider dashboard.
2. Copy SMTP host, port, username, password from their docs.
3. Add provided SPF/DKIM DNS records for best deliverability.

## Project Integration

Edit `public_html/includes/mail-config.php`:

```php
return [
    'test_mode' => true,
    'test_recipient' => 'vdsavaliya19@gmail.com',
    'production_recipient' => 'info@karuneshremedies.com',

    'smtp' => [
        'enabled' => true,            // set to true to use SMTP
        'host' => 'smtp.gmail.com',   // or your provider host
        'port' => 587,                // 587 (tls) or 465 (ssl)
        'secure' => 'tls',            // 'tls' or 'ssl'
        'username' => 'info@karuneshremedies.com',
        'password' => '<YOUR_SMTP_OR_APP_PASSWORD>',
        'from' => 'info@karuneshremedies.com',
        'from_name' => 'Karunesh Remedies Website',
    ],
];
```

Notes:
- Keep `test_mode` true while testing (routes all submissions to the test inbox).
- Later set `test_mode` to false to send to `production_recipient`.

## Install PHPMailer
Run this in the project root (`/opt/lampp/htdocs/kp`):

```bash
composer require phpmailer/phpmailer
```

The handler automatically loads `vendor/autoload.php` when SMTP is enabled.

## Test
1. Ensure `test_mode` is true and SMTP credentials are set.
2. Submit the “Send us a Message” form on the Contact page.
3. Check the test inbox (`vdsavaliya19@gmail.com`).
4. If the email doesn’t arrive:
   - Check spam/junk.
   - Verify SMTP username/password, host, port, and encryption.
   - Ensure the `from` address matches the authenticated username (some providers enforce this).
   - Confirm `vendor/autoload.php` exists (PHPMailer installed).
   - Make sure outbound ports 587/465 aren’t blocked by hosting/firewall.

## Go Live
1. In `public_html/includes/mail-config.php` set:
   - `'test_mode' => false`
2. Confirm `production_recipient` is `info@karuneshremedies.com`.
3. Optionally add CC/BCC (extend the handler to add addresses in PHPMailer section).

## Deliverability Tips
- Add/verify SPF record to include your SMTP provider or server.
- Enable DKIM if your provider supports it (highly recommended).
- Keep `From` consistent with the authenticated domain.
- Use a clear subject and proper Reply‑To (already set to the sender’s email).

## Security
- Never commit real SMTP passwords publicly.
- Prefer using app passwords or provider API keys.
- Restrict who has access to the server and repository.

## Files Touched by SMTP
- Config: `public_html/includes/mail-config.php`
- Handler: `public_html/forms/contact-submit.php` (auto‑switches between SMTP and PHP `mail()`)

If you want, I can enable SMTP now—just share which provider you’re using and the SMTP username/password (or app password).
