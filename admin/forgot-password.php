<?php
require_once __DIR__ . '/../includes/mailer.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $email = trim($_POST['email'] ?? '');
    $stmt = getDB()->prepare("SELECT id, name FROM admins WHERE email = ? AND status = 1 LIMIT 1");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();
    if ($admin) {
        $token = bin2hex(random_bytes(24));
        getDB()->prepare("UPDATE admins SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id = ?")->execute([$token, $admin['id']]);
        @mail($email, 'VR Forever Admin Password Reset', 'Reset link: ' . url('admin/login.php?token=' . $token));
    }
    $msg = 'If the email exists, a password reset link has been sent.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password | VR Forever Admin</title>
  <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:linear-gradient(135deg,#2E3192,#8E2A9E);">
  <div class="panel" style="width:100%;max-width:400px;padding:32px;">
    <h2 style="margin-bottom:14px;">Reset Password</h2>
    <?php if ($msg): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
    <form method="POST">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Admin Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Send Reset Link</button>
      <div style="text-align:center;margin-top:14px;font-size:0.85rem;"><a href="login.php">Back to Login</a></div>
    </form>
  </div>
</body>
</html>
