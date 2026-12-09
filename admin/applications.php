<?php
$adminTitle = 'Job Applications';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();
$jobId = (int)($_GET['job_id'] ?? 0);

$sql = "SELECT a.*, j.title_en AS job_title FROM job_applications a JOIN jobs j ON j.id = a.job_id";
$params = [];
if ($jobId > 0) {
    $sql .= " WHERE a.job_id = ?";
    $params[] = $jobId;
}
$sql .= " ORDER BY a.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$apps = $stmt->fetchAll();
?>
<div class="panel">
  <div class="panel-header">
    <h3>Job Applications</h3>
    <a href="export.php?type=applications" class="btn btn-orange btn-sm">Export CSV</a>
  </div>
  <table class="data-table">
    <thead><tr><th>Name</th><th>Job</th><th>Phone</th><th>Experience</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($apps as $a): ?>
        <tr>
          <td><?= e($a['name']) ?></td>
          <td><?= e($a['job_title']) ?></td>
          <td><?= e($a['phone']) ?></td>
          <td><?= e($a['experience']) ?></td>
          <td><strong><?= e($a['status']) ?></strong></td>
          <td>
            <a href="application-view.php?id=<?= (int)$a['id'] ?>" class="btn btn-primary btn-sm">View</a>
            <a href="download-resume.php?id=<?= (int)$a['id'] ?>" class="btn btn-orange btn-sm">Resume</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
