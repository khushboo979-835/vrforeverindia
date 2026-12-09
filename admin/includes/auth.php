<?php
require_once __DIR__ . '/../../includes/functions.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: ' . url('admin/login.php'));
    exit;
}

// Auto-logout after inactivity
if (!empty($_SESSION['admin_last_active']) && (time() - $_SESSION['admin_last_active'] > ADMIN_SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    header('Location: ' . url('admin/login.php?timeout=1'));
    exit;
}
$_SESSION['admin_last_active'] = time();

function require_super_admin(): void
{
    if (($_SESSION['admin_role'] ?? '') !== 'super_admin') {
        set_flash('error', 'Access denied. Super Admin privileges required.');
        header('Location: ' . url('admin/dashboard.php'));
        exit;
    }
}
