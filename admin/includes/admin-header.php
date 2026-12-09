<?php
require_once __DIR__ . '/auth.php';
$adminTitle = $adminTitle ?? 'Admin Panel';
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminTitle) ?> | VR Forever Admin</title>
  <link rel="icon" href="<?= e(url('assets/images/favicon.png')) ?>" type="image/png">
  <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body>
<div class="admin-wrap">
  <?php require __DIR__ . '/admin-sidebar.php'; ?>
  <div class="admin-main">
    <header class="admin-topbar">
      <strong><?= e($adminTitle) ?></strong>
      <div style="display:flex;align-items:center;gap:14px;font-size:0.88rem;">
        <span>Welcome, <strong><?= e($_SESSION['admin_name'] ?? 'Admin') ?></strong> (<?= e($_SESSION['admin_role'] ?? '') ?>)</span>
        <a href="<?= e(url('index.php')) ?>" target="_blank">View Site ↗</a>
        <a href="<?= e(url('admin/profile.php')) ?>">Profile</a>
        <a href="<?= e(url('admin/logout.php')) ?>" style="color:#d92d20;">Logout</a>
      </div>
    </header>
    <div class="admin-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>"><?= e($flash['message']) ?></div>
      <?php endif; ?>
