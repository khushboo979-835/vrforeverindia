<?php
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
$stmt = getDB()->prepare("SELECT * FROM pages WHERE slug = 'about' LIMIT 1");
$stmt->execute();
$page = $stmt->fetch() ?: [];
$extra = !empty($page['extra_json']) ? json_decode($page['extra_json'], true) : [];
?>
<section class="page-banner">
  <div class="container">
    <h1><?= e(tField($page, 'title') ?: t('nav_about')) ?></h1>
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(t('nav_home')) ?></a> / <span><?= e(t('nav_about')) ?></span></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card card-body" style="margin-bottom:32px;font-size:1.03rem;line-height:1.8;">
      <?= tField($page, 'content') ?>
    </div>
    <?php if (!empty($extra)): ?>
      <div class="grid grid-2">
        <?php if (!empty($extra['vision'])): ?>
          <div class="card card-body"><h3 style="margin-bottom:8px;">Our Vision</h3><p><?= e($extra['vision']) ?></p></div>
        <?php endif; ?>
        <?php if (!empty($extra['mission'])): ?>
          <div class="card card-body"><h3 style="margin-bottom:8px;">Our Mission</h3><p><?= e($extra['mission']) ?></p></div>
        <?php endif; ?>
        <?php if (!empty($extra['values'])): ?>
          <div class="card card-body"><h3 style="margin-bottom:8px;">Core Values</h3><p><?= e($extra['values']) ?></p></div>
        <?php endif; ?>
        <?php if (!empty($extra['quality'])): ?>
          <div class="card card-body"><h3 style="margin-bottom:8px;">Quality Standards</h3><p><?= e($extra['quality']) ?></p></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
