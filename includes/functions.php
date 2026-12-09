<?php
/**
 * Core Helper Functions
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lang.php';

/**
 * Escape HTML output
 */
function e(?string $str): string
{
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Generate URL-friendly slug
 */
function slug(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]+/', '-', $text);
    $text = trim($text, '-');
    return $text ?: 'item-' . uniqid();
}

/**
 * CSRF Token Helpers
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Flash Messages
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Get Site Setting from DB (cached per request)
 */
function getSetting(string $key, string $default = ''): string
{
    static $settings = null;
    if ($settings === null) {
        $settings = [];
        try {
            $stmt = getDB()->query("SELECT setting_key, setting_value FROM settings");
            while ($row = $stmt->fetch()) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Throwable $e) {
            // Ignore if DB not seeded yet
        }
    }
    return $settings[$key] ?? $default;
}

/**
 * Upload Image Safely
 */
function upload_image(array $file, string $subDir, int $maxSize = MAX_IMAGE_SIZE): array
{
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'No valid file uploaded.'];
    }
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'Image size exceeds 2MB limit.'];
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return ['success' => false, 'error' => 'Invalid image format. Allowed: JPG, PNG, WebP.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowedMimes, true)) {
        return ['success' => false, 'error' => 'Invalid image MIME type.'];
    }

    $targetDir = UPLOAD_PATH . '/' . trim($subDir, '/');
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $filename = bin2hex(random_bytes(12)) . '.' . $ext;
    $dest = $targetDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['success' => false, 'error' => 'Failed to save uploaded image.'];
    }

    return ['success' => true, 'path' => 'uploads/' . trim($subDir, '/') . '/' . $filename];
}

/**
 * Upload Resume Safely (PDF, DOC, DOCX)
 */
function upload_resume(array $file, int $maxSize = MAX_RESUME_SIZE): array
{
    if (empty($file['name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Please upload your resume.'];
    }
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'Resume size must be under 2MB.'];
    }

    $allowedExt = ['pdf', 'doc', 'docx'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        return ['success' => false, 'error' => 'Invalid resume format. Allowed: PDF, DOC, DOCX.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/octet-stream',
    ];
    if (!in_array($mime, $allowedMimes, true)) {
        return ['success' => false, 'error' => 'Invalid resume file type.'];
    }

    $targetDir = UPLOAD_PATH . '/resumes';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $filename = 'resume_' . date('Ymd') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $dest = $targetDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['success' => false, 'error' => 'Failed to store resume.'];
    }

    return ['success' => true, 'path' => 'uploads/resumes/' . $filename];
}

/**
 * Pagination Helper
 */
function paginate(int $total, int $perPage, int $currentPage): array
{
    $totalPages = max(1, (int)ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    return [
        'total' => $total,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => $offset,
    ];
}

/**
 * Rate Limiting (max 5 submissions/hour/IP)
 */
function check_rate_limit(string $table, string $ip): bool
{
    $allowedTables = ['distributor_inquiries', 'contact_inquiries', 'job_applications'];
    if (!in_array($table, $allowedTables, true)) {
        return true;
    }
    $stmt = getDB()->prepare("SELECT COUNT(*) FROM `{$table}` WHERE ip_address = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)");
    $stmt->execute([$ip]);
    return (int)$stmt->fetchColumn() < RATE_LIMIT_MAX_PER_HOUR;
}

/**
 * Admin Activity Logger
 */
function log_activity(string $action, string $module, string $details = ''): void
{
    if (empty($_SESSION['admin_id'])) {
        return;
    }
    try {
        $stmt = getDB()->prepare("INSERT INTO activity_logs (admin_id, admin_name, action, module, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_SESSION['admin_id'],
            $_SESSION['admin_name'] ?? 'Admin',
            $action,
            $module,
            $details,
            $_SERVER['REMOTE_ADDR'] ?? '',
        ]);
    } catch (Throwable $e) {
        error_log('Activity log error: ' . $e->getMessage());
    }
}

/**
 * Get Client IP
 */
function get_client_ip(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/**
 * Build URL with base
 */
function url(string $path = ''): string
{
    return BASE_URL . '/' . ltrim($path, '/');
}
