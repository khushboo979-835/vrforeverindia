<?php
$adminTitle = 'Users & Roles';
require_once __DIR__ . '/includes/admin-header.php';
require_super_admin();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $db->prepare("INSERT INTO admins (name, email, password, role, status) VALUES (?, ?, ?, ?, 1)")
       ->execute([trim($_POST['name']), trim($_POST['email']), $hash, $_POST['role']]);
    log_activity('Create', 'Users', 'Added admin user ' . trim($_POST['email']));
    set_flash('success', 'User created.');
    header('Location: users.php');
    exit;
}

$users = $db->query("SELECT id, name, email, role, status, last_login FROM admins ORDER BY id ASC")->fetchAll();
?>
<div class="panel">
  <h3 style="margin-bottom:14px;">Admin Users</h3>
  <table class="data-table">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Last Login</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= e($u['name']) ?></td>
          <td><?= e($u['email']) ?></td>
          <td><?= e($u['role']) ?></td>
          <td><?= e($u['last_login'] ?: 'Never') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<form method="POST" class="panel">
  <?= csrf_field() ?>
  <h3 style="margin-bottom:12px;">Add New Admin / Editor</h3>
  <div class="form-group"><label class="form-label">Name *</label><input type="text" name="name" class="form-control" required></div>
  <div class="form-group"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
  <div class="form-group"><label class="form-label">Password *</label><input type="password" name="password" class="form-control" required minlength="6"></div>
  <div class="form-group"><label class="form-label">Role</label>
    <select name="role" class="form-control"><option value="editor">Editor</option><option value="super_admin">Super Admin</option></select>
  </div>
  <button type="submit" class="btn btn-primary">Create User</button>
</form>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
