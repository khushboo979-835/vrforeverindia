<?php
$adminTitle = 'Distributor Leads';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

if (isset($_GET['del'], $_GET['csrf']) && verify_csrf($_GET['csrf'])) {
    $db->prepare("DELETE FROM distributor_inquiries WHERE id = ?")->execute([(int)$_GET['del']]);
    set_flash('success', 'Lead deleted.');
    header('Location: leads-distributor.php');
    exit;
}

$leads = $db->query("SELECT * FROM distributor_inquiries ORDER BY id DESC")->fetchAll();
?>
<div class="panel">
  <div class="panel-header">
    <h3>Distributor Inquiries</h3>
    <div style="display:flex;gap:10px;">
      <input type="text" id="tableSearch" placeholder="Search..." class="form-control" style="width:200px;">
      <a href="export.php?type=distributor" class="btn btn-orange btn-sm">Export CSV</a>
    </div>
  </div>
  <table class="data-table">
    <thead><tr><th>Name</th><th>Firm</th><th>Phone</th><th>State / City</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($leads as $l): ?>
        <tr>
          <td><?= e($l['name']) ?></td>
          <td><?= e($l['firm_name']) ?></td>
          <td><?= e($l['phone']) ?></td>
          <td><?= e($l['state'] . ' / ' . $l['city']) ?></td>
          <td><strong><?= e($l['status']) ?></strong></td>
          <td><?= e(date('d M Y', strtotime($l['created_at']))) ?></td>
          <td>
            <a href="lead-view.php?type=distributor&id=<?= (int)$l['id'] ?>" class="btn btn-primary btn-sm">View</a>
            <a href="?del=<?= (int)$l['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete?')" class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
