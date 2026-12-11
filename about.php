<?php
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
$stmt = getDB()->prepare("SELECT * FROM pages WHERE slug = 'about' LIMIT 1");
$stmt->execute();
$page = $stmt->fetch() ?: [];
$extra = !empty($page['extra_json']) ? json_decode($page['extra_json'], true) : [];
?>
<section class="section-cream" style="padding:130px 0 60px;">
  <div class="container">
    <span style="font-size:0.85rem;color:var(--muted);"><a href="<?= e(url('index.php')) ?>"><?= e(t('nav_home')) ?></a> / <?= e(t('nav_about')) ?></span>
    <h1 style="margin-top:10px;"><?= e(tField($page, 'title') ?: t('nav_about')) ?></h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cream-card" style="padding:36px;margin-bottom:36px;font-size:1.03rem;line-height:1.8;">
      <?= tField($page, 'content') ?: '<p>VR Forever India Pvt. Ltd. is a knowledge-based and technology-driven healthcare &amp; wellness company committed to Growing Body With Wisdom.</p>' ?>
    </div>
    <?php if (!empty($extra)): ?>
      <div class="grid grid-2">
        <?php if (!empty($extra['vision'])): ?>
          <div class="cream-card reveal-left"><span class="num-badge">01</span><h3 style="margin-bottom:8px;">Our Vision</h3><p style="color:var(--muted);"><?= e($extra['vision']) ?></p></div>
        <?php endif; ?>
        <?php if (!empty($extra['mission'])): ?>
          <div class="cream-card reveal-right"><span class="num-badge">02</span><h3 style="margin-bottom:8px;">Our Mission</h3><p style="color:var(--muted);"><?= e($extra['mission']) ?></p></div>
        <?php endif; ?>
        <?php if (!empty($extra['values'])): ?>
          <div class="cream-card reveal-left"><span class="num-badge">03</span><h3 style="margin-bottom:8px;">Core Values</h3><p style="color:var(--muted);"><?= e($extra['values']) ?></p></div>
        <?php endif; ?>
        <?php if (!empty($extra['quality'])): ?>
          <div class="cream-card reveal-right"><span class="num-badge">04</span><h3 style="margin-bottom:8px;">Quality Control</h3><p style="color:var(--muted);"><?= e($extra['quality']) ?></p></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
