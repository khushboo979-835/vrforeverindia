<?php
require_once __DIR__ . '/../includes/functions.php';
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } else {
        $db = getDB();
        $ip = get_client_ip();
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        // Check brute-force lock
        $lockStmt = $db->prepare("SELECT * FROM login_attempts WHERE ip_address = ? LIMIT 1");
        $lockStmt->execute([$ip]);
        $attempt = $lockStmt->fetch();

        if ($attempt && $attempt['locked_until'] && strtotime($attempt['locked_until']) > time()) {
            $error = 'Too many failed attempts. Please try again after 15 minutes.';
        } else {
            $stmt = $db->prepare("SELECT * FROM admins WHERE email = ? AND status = 1 LIMIT 1");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $db->prepare("DELETE FROM login_attempts WHERE ip_address = ?")->execute([$ip]);
                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_role'] = $admin['role'];
                $_SESSION['admin_last_active'] = time();

                $db->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?")->execute([$admin['id']]);
                log_activity('Login', 'Auth', 'Admin logged in');

                if ($admin['must_change_password']) {
                    set_flash('error', 'Please change your default password immediately.');
                    header('Location: ' . url('admin/profile.php'));
                } else {
                    header('Location: ' . url('admin/dashboard.php'));
                }
                exit;
            } else {
                $newAttempts = ($attempt ? (int)$attempt['attempts'] : 0) + 1;
                $lockedUntil = ($newAttempts >= MAX_LOGIN_ATTEMPTS) ? date('Y-m-d H:i:s', time() + (LOGIN_LOCKOUT_MINUTES * 60)) : null;
                if ($attempt) {
                    $db->prepare("UPDATE login_attempts SET attempts = ?, locked_until = ?, last_attempt = NOW() WHERE ip_address = ?")
                       ->execute([$newAttempts, $lockedUntil, $ip]);
                } else {
                    $db->prepare("INSERT INTO login_attempts (ip_address, email, attempts, locked_until) VALUES (?, ?, ?, ?)")
                       ->execute([$ip, $email, $newAttempts, $lockedUntil]);
                }
                $error = 'Invalid email or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | VR Forever India Pvt. Ltd.</title>
  <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:linear-gradient(135deg,#2E3192,#8E2A9E);">
  <div class="panel" style="width:100%;max-width:400px;padding:32px;">
    <div style="text-align:center;margin-bottom:20px;">
      <img src="<?= e(url('assets/images/logo.png')) ?>" alt="VR Forever" style="height:60px;margin:0 auto 10px;">
      <h2 style="color:var(--deep-indigo);">Admin Login</h2>
    </div>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <?php if (isset($_GET['timeout'])): ?><div class="alert alert-error">Session expired due to inactivity.</div><?php endif; ?>
    <form method="POST">
      <?= csrf_field() ?>
      <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Sign In</button>
      <div style="text-align:center;margin-top:14px;font-size:0.85rem;">
        <a href="forgot-password.php">Forgot Password?</a>
      </div>
    </form>
  </div>
</body>
</html>
