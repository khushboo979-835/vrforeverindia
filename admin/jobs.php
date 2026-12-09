<?php
$adminTitle = 'Jobs & Careers';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();

if (isset($_GET['delete'], $_GET['csrf']) && verify_csrf($_GET['csrf'])) {
    $db->prepare("DELETE FROM jobs WHERE id = ?")->execute([(int)$_GET['delete']]);
    set_flash('success', 'Job deleted.');
    header('Location: jobs.php');
    exit;
}

$jobs = $db->query("SELECT j.*, (SELECT COUNT(*) FROM job_applications a WHERE a.job_id = j.id) AS app_count FROM jobs j ORDER BY j.id DESC")->fetchAll();
?>
<div class="panel">
  <div class="panel-header">
    <h3>Job Openings</h3>
    <a href="job-form.php" class="btn btn-primary">+ Post New Job</a>
  </div>
  <table class="data-table">
    <thead><tr><th>Title</th><th>Department</th><th>Location</th><th>Applications</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($jobs as $j): ?>
        <tr>
          <td><?= e($j['title_en']) ?></td>
          <td><?= e($j['department']) ?></td>
          <td><?= e($j['location']) ?></td>
          <td><a href="applications.php?job_id=<?= (int)$j['id'] ?>" class="btn btn-orange btn-sm"><?= (int)$j['app_count'] ?> View</a></td>
          <td><?= $j['status'] ? 'Open' : 'Closed' ?></td>
          <td>
            <a href="job-form.php?id=<?= (int)$j['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
            <a href="?delete=<?= (int)$j['id'] ?>&csrf=<?= e(csrf_token()) ?>" onclick="return confirm('Delete job?')" class="btn btn-danger btn-sm">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
