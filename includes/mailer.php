<?php
/**
 * Email Notification Helper
 */
require_once __DIR__ . '/functions.php';

function send_admin_notification(string $subject, string $htmlBody): bool
{
    $to = getSetting('notification_email', 'admin@vrforever.in');
    if (empty($to)) {
        return false;
    }

    $headers = [
        'MIME-Version: 1.0',
        'Content-type: text/html; charset=UTF-8',
        'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM_EMAIL . '>',
        'Reply-To: ' . MAIL_FROM_EMAIL,
    ];

    // On cPanel shared hosting, PHP mail() is configured by default.
    // If SMTP_ENABLED is true, integrate PHPMailer here.
    return @mail($to, $subject, $htmlBody, implode("\r\n", $headers));
}
