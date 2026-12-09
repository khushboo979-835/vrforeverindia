<?php
require_once __DIR__ . '/includes/functions.php';
$slug = trim($_GET['job'] ?? '');
$stmt = getDB()->prepare("SELECT * FROM jobs WHERE slug = ? AND status = 1 LIMIT 1");
$stmt->execute([$slug]);
$job = $stmt->fetch();

if (!$job) {
    header('HTTP/1.0 404 Not Found');
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = 'Apply: ' . tField($job, 'title');
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
  <div class="container">
    <h1><?= e(tField($job, 'title')) ?></h1>
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(t('nav_home')) ?></a> / <a href="<?= e(url('careers.php')) ?>"><?= e(t('nav_careers')) ?></a> / <span>Apply</span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid grid-2" style="align-items:start;">
      <div class="card card-body">
        <h3 style="margin-bottom:12px;">Job Details</h3>
        <p><strong>Department:</strong> <?= e($job['department']) ?></p>
        <p><strong>Location:</strong> <?= e($job['location']) ?></p>
        <p><strong>Type:</strong> <?= e($job['job_type']) ?></p>
        <p><strong>Experience:</strong> <?= e($job['experience']) ?></p>
        <p style="margin-bottom:16px;"><strong>Qualification:</strong> <?= e($job['qualification']) ?></p>
        <div><?= tField($job, 'description') ?></div>
      </div>

      <div class="card card-body">
        <h3 style="margin-bottom:16px;">Submit Your Application</h3>
        <form action="<?= e(url('api/submit-career.php')) ?>" method="POST" enctype="multipart/form-data" data-ajax-form>
          <?= csrf_field() ?>
          <input type="hidden" name="job_id" value="<?= (int)$job['id'] ?>">
          <input type="text" name="website" style="display:none;" tabindex="-1" autocomplete="off">
          <div class="form-alert"></div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_name')) ?> *</label>
            <input type="text" name="name" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_email')) ?> *</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label"><?= e(t('lbl_phone')) ?> *</label>
            <input type="tel" name="phone" class="form-control" pattern="[6-9][0-9]{9}" required>
          </div>
          <div class="form-group">
            <label class="form-label">Qualification *</label>
            <input type="text" name="qualification" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Total Experience *</label>
            <input type="text" name="experience" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Current Location *</label>
            <input type="text" name="current_location" class="form-control" required>
          </div>
          <div class="form-group">
            <label class="form-label">Resume (PDF/DOC/DOCX, Max 2MB) *</label>
            <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
          </div>
          <div class="form-group">
            <label class="form-label">Cover Note</label>
            <textarea name="cover_note" rows="3" class="form-control"></textarea>
          </div>
          <button type="submit" class="btn btn-primary"><?= e(t('btn_submit')) ?></button>
        </form>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
