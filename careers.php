<?php
$pageTitle = 'Careers';
require_once __DIR__ . '/includes/header.php';
$jobs = getDB()->query("SELECT * FROM jobs WHERE status = 1 AND (last_date IS NULL OR last_date >= CURDATE()) ORDER BY id DESC")->fetchAll();
?>
<section class="section-cream" style="padding:130px 0 60px;">
  <div class="container">
    <h1><?= e(t('nav_careers')) ?></h1>
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(t('nav_home')) ?></a> / <span><?= e(t('nav_careers')) ?></span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (empty($jobs)): ?>
      <div class="card card-body" style="text-align:center;">
        <p>No active openings at the moment. You can still send your CV to <a href="mailto:<?= e(getSetting('email')) ?>"><?= e(getSetting('email')) ?></a>.</p>
      </div>
    <?php else: ?>
      <div class="grid grid-2">
        <?php foreach ($jobs as $job): ?>
          <div class="card card-body">
            <span class="badge-green"><?= e($job['job_type']) ?></span>
            <h3 style="margin:10px 0 8px;"><?= e(tField($job, 'title')) ?></h3>
            <p style="color:var(--muted);font-size:0.9rem;margin-bottom:12px;">
              📍 <?= e($job['location']) ?> &nbsp;|&nbsp; 💼 <?= e($job['experience']) ?>
              <?php if ($job['last_date']): ?> &nbsp;|&nbsp; 📅 Last Date: <?= e(date('d M Y', strtotime($job['last_date']))) ?><?php endif; ?>
            </p>
            <a href="<?= e(url('career-apply.php?job=' . urlencode($job['slug']))) ?>" class="btn btn-primary btn-sm"><?= e(t('btn_apply_now')) ?></a>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
