<?php
require_once __DIR__ . '/../includes/functions.php';
log_activity('Logout', 'Auth', 'Admin logged out');
session_unset();
session_destroy();
header('Location: ' . url('admin/login.php'));
exit;
