<?php
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
$stmt = getDB()->prepare("SELECT * FROM pages WHERE slug = 'about' LIMIT 1");
$stmt->execute();
$page = $stmt->fetch() ?: [];
$extra = !empty($page['extra_json']) ? json_decode($page['extra_json'], true) : [];
?>
<section class="section-forest" style="padding:150px 0 70px;color:#fff;">
  <div class="container">
    <span class="eyebrow" style="color:var(--accent-cyan);">WHO-GMP &amp; ISO CERTIFIED</span>
    <h1 style="color:#fff;margin-bottom:12px;"><?= e(tField($page, 'title') ?: t('nav_about')) ?></h1>
    <p style="opacity:0.85;max-width:600px;">Growing Body With Wisdom — enriching lives through science-backed botanical healthcare, nutrition, and personal care.</p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;gap:48px;margin-bottom:56px;">
      <div class="cream-card reveal-left" style="padding:36px;font-size:1.02rem;line-height:1.85;">
        <?= tField($page, 'content') ?: '<p>VR Forever India Pvt. Ltd. is a knowledge-based and technology-driven healthcare &amp; wellness company committed to Growing Body With Wisdom.</p>' ?>
      </div>
      <div class="reveal-right" style="text-align:center;">
        <img src="<?= e(url('assets/images/commitment-hands.png')) ?>" alt="VR Forever Wellness" style="border-radius:24px;box-shadow:0 20px 44px rgba(22,17,58,0.12);margin:0 auto;">
      </div>
    </div>

    <?php if (!empty($extra)): ?>
      <div class="grid grid-2">
        <?php if (!empty($extra['vision'])): ?>
          <div class="cream-card reveal-left" style="padding:30px;"><span class="eyebrow">01</span><h3 style="margin-bottom:8px;">Our Vision</h3><p style="color:var(--muted);"><?= e($extra['vision']) ?></p></div>
        <?php endif; ?>
        <?php if (!empty($extra['mission'])): ?>
          <div class="cream-card reveal-right" style="padding:30px;"><span class="eyebrow">02</span><h3 style="margin-bottom:8px;">Our Mission</h3><p style="color:var(--muted);"><?= e($extra['mission']) ?></p></div>
        <?php endif; ?>
        <?php if (!empty($extra['values'])): ?>
          <div class="cream-card reveal-left" style="padding:30px;"><span class="eyebrow">03</span><h3 style="margin-bottom:8px;">Core Values</h3><p style="color:var(--muted);"><?= e($extra['values']) ?></p></div>
        <?php endif; ?>
        <?php if (!empty($extra['quality'])): ?>
          <div class="cream-card reveal-right" style="padding:30px;"><span class="eyebrow">04</span><h3 style="margin-bottom:8px;">Quality Control</h3><p style="color:var(--muted);"><?= e($extra['quality']) ?></p></div>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
