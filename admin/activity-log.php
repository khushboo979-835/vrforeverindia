<?php
$adminTitle = 'Activity Log';
require_once __DIR__ . '/includes/admin-header.php';
require_super_admin();
$logs = getDB()->query("SELECT * FROM activity_logs ORDER BY id DESC LIMIT 100")->fetchAll();
?>
<div class="panel">
  <h3 style="margin-bottom:14px;">Recent Admin Activity</h3>
  <table class="data-table">
    <thead><tr><th>Admin</th><th>Action</th><th>Module</th><th>Details</th><th>IP</th><th>Time</th></tr></thead>
    <tbody>
      <?php foreach ($logs as $l): ?>
        <tr>
          <td><?= e($l['admin_name']) ?></td>
          <td><?= e($l['action']) ?></td>
          <td><?= e($l['module']) ?></td>
          <td><?= e($l['details']) ?></td>
          <td><?= e($l['ip_address']) ?></td>
          <td><?= e($l['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
