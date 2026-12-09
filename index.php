<?php
require_once __DIR__ . '/includes/header.php';
$db = getDB();

$slides = $db->query("SELECT * FROM home_slides WHERE status = 1 ORDER BY sort_order ASC LIMIT 1")->fetch();
$counters = $db->query("SELECT * FROM home_sections WHERE section_type = 'counter' AND status = 1 ORDER BY sort_order ASC")->fetchAll();
$whyUs = $db->query("SELECT * FROM home_sections WHERE section_type = 'why_choose_us' AND status = 1 ORDER BY sort_order ASC")->fetchAll();
$categories = $db->query("SELECT * FROM categories WHERE status = 1 ORDER BY sort_order ASC LIMIT 6")->fetchAll();
$featuredProducts = $db->query("SELECT p.*, c.name_en AS cat_en, c.name_hi AS cat_hi, c.name_bn AS cat_bn, c.name_or AS cat_or FROM products p JOIN categories c ON c.id = p.category_id WHERE p.status = 1 AND p.is_featured = 1 ORDER BY p.id DESC LIMIT 6")->fetchAll();
?>

<!-- 1. Full-Viewport Aurora Hero -->
<section class="aurora-bg" style="min-height:100vh;display:flex;align-items:center;padding:120px 0 80px;color:#fff;position:relative;overflow:hidden;">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;gap:48px;">
      <div>
        <span class="section-badge" style="background:rgba(255,255,255,0.14);color:#fff;">✨ Care. For Life. Forever.</span>
        <h1 style="color:#fff;margin-bottom:20px;"><?= e($slides ? tField($slides, 'title') : 'Adding Smiles to Life Through Natural Wellness') ?></h1>
        <p style="font-size:1.12rem;opacity:0.9;margin-bottom:32px;max-width:540px;"><?= e($slides ? tField($slides, 'subtitle') : '') ?></p>
        <div style="display:flex;gap:14px;flex-wrap:wrap;">
          <a href="<?= e(url('products.php')) ?>" class="btn btn-primary" data-cursor="Explore"><?= e(t('btn_explore_products')) ?> →</a>
          <a href="<?= e(url('distributor.php#distributor-form')) ?>" class="btn btn-glass"><?= e(t('btn_become_distributor')) ?></a>
        </div>
      </div>

      <div style="position:relative;text-align:center;">
        <div class="glass-card float-slow" style="padding:28px;display:inline-block;background:rgba(255,255,255,0.12);border-color:rgba(255,255,255,0.25);">
          <img src="<?= e(url('uploads/products/fruton.jpg')) ?>" alt="Fruton Multi Fruit Capsules" style="max-height:360px;border-radius:20px;margin:0 auto;">
        </div>
        <div class="glass-card float-med" style="position:absolute;top:16px;left:0;padding:10px 18px;font-size:0.82rem;font-weight:700;color:var(--deep-indigo);">
          🛡️ 100% Quality Assured
        </div>
        <div class="glass-card float-slow" style="position:absolute;bottom:20px;right:0;padding:10px 18px;font-size:0.82rem;font-weight:700;color:var(--accent-green);">
          🌿 6 Wellness Verticals
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Trust Marquee -->
<div class="marquee-wrap">
  <div class="marquee-track">
    <?php for ($m = 0; $m < 2; $m++): ?>
      <span class="marquee-item"><span class="dot"></span> GMP Certified Quality</span>
      <span class="marquee-item"><span class="dot"></span> 16 Natural Fruit Extracts</span>
      <span class="marquee-item"><span class="dot"></span> Pan-India Distributor Network</span>
      <span class="marquee-item"><span class="dot"></span> 6 Specialized Care Categories</span>
      <span class="marquee-item"><span class="dot"></span> Lab Tested Formulations</span>
    <?php endfor; ?>
  </div>
</div>

<!-- 3. 6 Worlds of Wellness (Categories) -->
<section class="section section-soft" style="overflow:hidden;">
  <div class="outlined-bg-text" style="top:30px;left:4%;">WELLNESS</div>
  <div class="container" style="position:relative;z-index:1;">
    <div style="text-align:center;max-width:680px;margin:0 auto 48px;" class="reveal-up">
      <span class="section-badge">6 Worlds of Wellness</span>
      <h2><?= e(t('sec_categories')) ?></h2>
    </div>
    <div class="grid grid-3">
      <?php
      $catGrads = [
        'linear-gradient(135deg, #f3e8ff, #fff)',
        'linear-gradient(135deg, #e0f7fa, #fff)',
        'linear-gradient(135deg, #fce4ec, #fff)',
        'linear-gradient(135deg, #fff3e0, #fff)',
        'linear-gradient(135deg, #ede7f6, #fff)',
        'linear-gradient(135deg, #e8f5e9, #fff)',
      ];
      foreach ($categories as $idx => $cat): ?>
        <a href="<?= e(url('category.php?slug=' . urlencode($cat['slug']))) ?>" class="bento-tile reveal-up" data-cursor="View" style="background:<?= $catGrads[$idx % 6] ?>;display:block;">
          <span style="font-size:2rem;display:block;margin-bottom:12px;">🌿</span>
          <h3 style="margin-bottom:8px;"><?= e(tField($cat, 'name')) ?></h3>
          <p style="color:var(--muted);font-size:0.92rem;margin-bottom:14px;"><?= e(tField($cat, 'description')) ?></p>
          <span style="font-weight:700;color:var(--primary-purple);font-size:0.88rem;">Explore →</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 4. Featured Products Showcase -->
<section class="section" style="overflow:hidden;">
  <div class="outlined-bg-text" style="top:30px;right:4%;">PRODUCTS</div>
  <div class="container" style="position:relative;z-index:1;">
    <div style="text-align:center;max-width:680px;margin:0 auto 48px;" class="reveal-up">
      <span class="section-badge">Premium Formulations</span>
      <h2><?= e(t('sec_featured_products')) ?></h2>
    </div>
    <div class="grid grid-3">
      <?php foreach ($featuredProducts as $prod): ?>
        <div class="prod-card reveal-up" data-cursor="Explore">
          <span class="prod-badge">Featured</span>
          <div class="prod-visual">
            <div class="prod-blob"></div>
            <img src="<?= e(url($prod['main_image'] ?: 'assets/images/logo.png')) ?>" alt="<?= e(tField($prod, 'name')) ?>" loading="lazy">
          </div>
          <span style="font-size:0.78rem;font-weight:700;color:var(--accent-green);text-transform:uppercase;"><?= e($prod['cat_' . getLang()] ?: $prod['cat_en']) ?></span>
          <h3 style="margin:6px 0 8px;"><?= e(tField($prod, 'name')) ?></h3>
          <p style="color:var(--muted);font-size:0.9rem;margin-bottom:18px;flex:1;"><?= e(mb_strimwidth(tField($prod, 'short_desc'), 0, 95, '...')) ?></p>
          <div style="display:flex;gap:10px;">
            <a href="<?= e(url('product.php?slug=' . urlencode($prod['slug']))) ?>" class="btn btn-outline btn-sm" style="flex:1;"><?= e(t('btn_read_more')) ?></a>
            <button type="button" onclick="openEnquiryDrawer('<?= e(addslashes(tField($prod, 'name'))) ?>')" class="btn btn-primary btn-sm">Enquire</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:40px;">
      <a href="<?= e(url('products.php')) ?>" class="btn btn-purple"><?= e(t('btn_view_all')) ?></a>
    </div>
  </div>
</section>

<!-- 5. Bento Grid: Why VR Forever -->
<section class="section section-soft">
  <div class="container">
    <div style="text-align:center;max-width:680px;margin:0 auto 48px;" class="reveal-up">
      <span class="section-badge">Care Meets Future</span>
      <h2><?= e(t('sec_why_choose_us')) ?></h2>
    </div>
    <div class="bento-grid">
      <?php foreach ($whyUs as $i => $w): ?>
        <div class="bento-tile reveal-up <?= $i === 0 ? 'bento-span-2' : '' ?>" style="<?= $i === 0 ? 'background:var(--signature-grad);color:#fff;' : '' ?>">
          <h3 style="margin-bottom:10px;<?= $i === 0 ? 'color:#fff;' : '' ?>"><?= e(tField($w, 'title')) ?></h3>
          <p style="<?= $i === 0 ? 'opacity:0.9;' : 'color:var(--muted);' ?>"><?= e(tField($w, 'description')) ?></p>
        </div>
      <?php endforeach; ?>
      <?php foreach ($counters as $c): ?>
        <div class="bento-tile reveal-up" style="text-align:center;">
          <div style="font-size:2.4rem;font-weight:800;color:var(--primary-purple);font-family:var(--font-heading);"><?= e($c['stat_value']) ?></div>
          <div style="font-size:0.9rem;color:var(--muted);font-weight:600;"><?= e(tField($c, 'title')) ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. Dark Aurora Distributor CTA -->
<section class="section aurora-bg" style="color:#fff;text-align:center;">
  <div class="container reveal-up">
    <span class="section-badge" style="background:rgba(255,255,255,0.14);color:#fff;">Pan-India Partnership</span>
    <h2 style="color:#fff;font-size:clamp(2.2rem,5vw,3.8rem);margin-bottom:14px;">Grow With Us</h2>
    <p style="max-width:620px;margin:0 auto 30px;opacity:0.9;font-size:1.08rem;"><?= e(t('sec_distributor_cta_sub')) ?></p>
    <a href="<?= e(url('distributor.php#distributor-form')) ?>" class="btn btn-primary" data-cursor="Join"><?= e(t('btn_become_distributor')) ?> →</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
