<?php
$smtpPassword = getenv('CONTACT_SMTP_PASSWORD');
$secretsFile = __DIR__ . '/secrets.php';
$secrets = is_file($secretsFile) ? require $secretsFile : [];

return [
    'app_name' => 'YOUR_APP_NAME',
    'app_url' => '',
    'timezone' => 'Asia/Dubai',
    'session_name' => 'YOUR_SESSION_NAME',
    'uploads_dir' => __DIR__ . '/../public_html/assets/uploads',
    'uploads_url' => '/assets/uploads',
    'contact_recipient_email' => 'YOUR_CONTACT_EMAIL',
    'contact_from_email' => 'YOUR_FROM_EMAIL',
    'contact_smtp_enabled' => true,
    'contact_smtp_host' => 'YOUR_SMTP_HOST',
    'contact_smtp_port' => 465,
    'contact_smtp_username' => 'YOUR_SMTP_USERNAME',
    'contact_smtp_password' => (string) ($secrets['contact_smtp_password'] ?? (is_string($smtpPassword) ? $smtpPassword : '')),
    'contact_smtp_encryption' => 'ssl',
    'max_upload_size' => 2 * 1024 * 1024,
    'allowed_upload_extensions' => ['jpg', 'jpeg', 'png', 'webp'],
    'allowed_upload_mime_types' => ['image/jpeg', 'image/png', 'image/webp'],
    'login_limit_attempts' => 5,
    'login_limit_window' => 900,
];
