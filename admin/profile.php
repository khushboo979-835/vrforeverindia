<?php
$adminTitle = 'My Profile';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $newPass = $_POST['new_password'] ?? '';
    if (strlen($newPass) < 6) {
        set_flash('error', 'Password must be at least 6 characters.');
    } else {
        $hash = password_hash($newPass, PASSWORD_BCRYPT);
        $db->prepare("UPDATE admins SET password = ?, must_change_password = 0 WHERE id = ?")->execute([$hash, $_SESSION['admin_id']]);
        log_activity('Update', 'Profile', 'Changed password');
        set_flash('success', 'Password updated successfully.');
    }
    header('Location: profile.php');
    exit;
}
?>
<form method="POST" class="panel" style="max-width:480px;">
  <?= csrf_field() ?>
  <h3 style="margin-bottom:14px;">Change Password</h3>
  <div class="form-group"><label class="form-label">New Password (min 6 chars)</label><input type="password" name="new_password" class="form-control" required minlength="6"></div>
  <button type="submit" class="btn btn-primary">Update Password</button>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
