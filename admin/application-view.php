<?php
$adminTitle = 'Application Details';
require_once __DIR__ . '/includes/admin-header.php';
$db = getDB();
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf($_POST['csrf_token'] ?? '')) {
    $db->prepare("UPDATE job_applications SET status = ?, notes = ? WHERE id = ?")->execute([$_POST['status'], $_POST['notes'], $id]);
    set_flash('success', 'Application updated.');
    header('Location: application-view.php?id=' . $id);
    exit;
}

$stmt = $db->prepare("SELECT a.*, j.title_en AS job_title FROM job_applications a JOIN jobs j ON j.id = a.job_id WHERE a.id = ?");
$stmt->execute([$id]);
$app = $stmt->fetch();
if (!$app) { echo '<div class="alert alert-error">Not found.</div>'; require __DIR__ . '/includes/admin-footer.php'; exit; }
?>
<div class="panel">
  <h3 style="margin-bottom:14px;"><?= e($app['name']) ?> — <?= e($app['job_title']) ?></h3>
  <p><strong>Email:</strong> <?= e($app['email']) ?> | <strong>Phone:</strong> <?= e($app['phone']) ?></p>
  <p><strong>Qualification:</strong> <?= e($app['qualification']) ?> | <strong>Experience:</strong> <?= e($app['experience']) ?></p>
  <p><strong>Location:</strong> <?= e($app['current_location']) ?></p>
  <p style="margin:12px 0;"><strong>Cover Note:</strong><br><?= nl2br(e($app['cover_note'])) ?></p>
  <a href="download-resume.php?id=<?= (int)$app['id'] ?>" class="btn btn-orange btn-sm" style="margin-bottom:20px;">Download Resume</a>

  <form method="POST">
    <?= csrf_field() ?>
    <div class="form-group">
      <label class="form-label">Status</label>
      <select name="status" class="form-control">
        <?php foreach (['New','Shortlisted','Rejected'] as $st): ?>
          <option value="<?= $st ?>" <?= $app['status']===$st?'selected':'' ?>><?= $st ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label class="form-label">Internal Notes</label><textarea name="notes" rows="3" class="form-control"><?= e($app['notes']) ?></textarea></div>
    <button type="submit" class="btn btn-primary">Update Status</button>
  </form>
</div>
<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
