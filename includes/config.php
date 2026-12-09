<?php
/**
 * VR Forever India Pvt. Ltd. — Application Configuration
 */

// Environment: set to 'production' on live cPanel server
define('APP_ENV', 'production');

if (APP_ENV === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', __DIR__ . '/../logs/php-error.log');
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

// Secure session settings
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? 80) == 443);
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Database Credentials (Hostinger)
define('DB_HOST', 'localhost');
define('DB_NAME', 'u980414876_vrforever');
define('DB_USER', 'u980414876_vruser');
define('DB_PASS', 'IF75>p>9X');
define('DB_CHARSET', 'utf8mb4');

// Base URL (No trailing slash. Auto-detected if not hardcoded)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
// Adjust if called from /admin or /api
$basePath = preg_replace('#/(admin|api)$#', '', rtrim($scriptDir, '/'));
define('BASE_URL', $protocol . $host . ($basePath === '/' ? '' : $basePath));

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads');

// Upload limits
define('MAX_IMAGE_SIZE', 2 * 1024 * 1024); // 2MB
define('MAX_RESUME_SIZE', 2 * 1024 * 1024); // 2MB

// Security
define('ADMIN_SESSION_TIMEOUT', 1800); // 30 minutes
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_MINUTES', 15);
define('RATE_LIMIT_MAX_PER_HOUR', 5);

// Optional Google reCAPTCHA v3
define('RECAPTCHA_SITE_KEY', '');
define('RECAPTCHA_SECRET_KEY', '');

// SMTP / Mailer Settings
define('MAIL_FROM_EMAIL', 'noreply@vrforever.in');
define('MAIL_FROM_NAME', 'VR Forever India Pvt. Ltd.');
define('SMTP_ENABLED', false); // Set true if using SMTP
define('SMTP_HOST', 'mail.vrforever.in');
define('SMTP_PORT', 587);
define('SMTP_USER', 'noreply@vrforever.in');
define('SMTP_PASS', '');
