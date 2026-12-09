<?php
$adminTitle = 'Leadership';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

if (isset($_GET['delete'], $_GET['csrf']) && verify_csrf($_GET['csrf'])) {
    $db->prepare("DELETE FROM leadership WHERE id = ?")->execute([(int)$_GET['delete']]);
    set_flash('success', 'Member deleted.');
    header('Location: leadership.php');
    exit;
}

$members = $db->query("SELECT * FROM leadership ORDER BY sort_order ASC")->fetchAll();
?>
<div class="panel">
  <div class="panel-header">
    <h3>Leadership Team</h3>
    <a href="leadership-form.php" class="btn btn-primary">+ Add Member</a>
  </div>
  <table class="data-table">
    <thead><tr><th>Order</th><th>Name</th><th>Designation (EN)</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($members as $m): ?>
        <tr>
          <td><?= (int)$m['sort_order'] ?></td>
          <td><?= e($m['name']) ?></td>
          <td><?= e($m['designation_en']) ?></td>
          <td>
            <a href="leadership-form.php?id=<?= (int)$m['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="?delete=<?= (int)$m['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
