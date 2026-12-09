<?php
$adminTitle = 'Dashboard';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

$totalProducts = (int)$db->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalCats = (int)$db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$newDistLeads = (int)$db->query("SELECT COUNT(*) FROM distributor_inquiries WHERE status = 'New'")->fetchColumn();
$newContactLeads = (int)$db->query("SELECT COUNT(*) FROM contact_inquiries WHERE status = 'New'")->fetchColumn();
$openJobs = (int)$db->query("SELECT COUNT(*) FROM jobs WHERE status = 1")->fetchColumn();
$totalApps = (int)$db->query("SELECT COUNT(*) FROM job_applications")->fetchColumn();

$latestDist = $db->query("SELECT id, name, firm_name, phone, state, status, created_at FROM distributor_inquiries ORDER BY id DESC LIMIT 5")->fetchAll();
?>
<div class="stat-grid">
  <div class="stat-card"><h3><?= $totalProducts ?></h3><p>Total Products</p></div>
  <div class="stat-card"><h3><?= $totalCats ?></h3><p>Categories</p></div>
  <div class="stat-card"><h3><?= $newDistLeads ?></h3><p>New Distributor Leads</p></div>
  <div class="stat-card"><h3><?= $newContactLeads ?></h3><p>New Contact Enquiries</p></div>
  <div class="stat-card"><h3><?= $openJobs ?></h3><p>Open Jobs</p></div>
  <div class="stat-card"><h3><?= $totalApps ?></h3><p>Job Applications</p></div>
</div>

<div class="panel">
  <div class="panel-header">
    <h3>Latest 5 Distributor Inquiries</h3>
    <a href="leads-distributor.php" class="btn btn-primary btn-sm">View All</a>
  </div>
  <table class="data-table">
    <thead><tr><th>Name</th><th>Firm</th><th>Phone</th><th>State</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
      <?php foreach ($latestDist as $ld): ?>
        <tr>
          <td><?= e($ld['name']) ?></td>
          <td><?= e($ld['firm_name']) ?></td>
          <td><?= e($ld['phone']) ?></td>
          <td><?= e($ld['state']) ?></td>
          <td><strong><?= e($ld['status']) ?></strong></td>
          <td><?= e(date('d M Y', strtotime($ld['created_at']))) ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
