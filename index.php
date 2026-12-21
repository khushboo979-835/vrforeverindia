<?php
require_once __DIR__ . '/includes/header.php';
$db = getDB();

$categories = $db->query("SELECT * FROM categories WHERE status = 1 ORDER BY sort_order ASC LIMIT 6")->fetchAll();
$featuredProducts = $db->query("SELECT p.*, c.name_en AS cat_en, c.name_hi AS cat_hi, c.name_bn AS cat_bn, c.name_or AS cat_or FROM products p JOIN categories c ON c.id = p.category_id WHERE p.status = 1 AND p.is_featured = 1 ORDER BY p.id DESC LIMIT 4")->fetchAll();
$faqs = $db->query("SELECT * FROM distributor_content WHERE content_type = 'faq' AND status = 1 ORDER BY sort_order ASC LIMIT 4")->fetchAll();
?>

<!-- 1. Full-Bleed Lab-to-Product Video Hero + 3 Floating Product Cards -->
<section class="section-forest" style="position:relative;overflow:hidden;padding:150px 0 90px;min-height:94vh;display:flex;align-items:center;">
  <video autoplay muted loop playsinline poster="<?= e(url('assets/images/hero-wellness.png')) ?>" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
    <source src="<?= e(url('assets/images/gemini_generated_video.mp4')) ?>" type="video/mp4">
  </video>
  <div style="position:absolute;inset:0;background:linear-gradient(135deg, rgba(22,17,58,0.82) 0%, rgba(46,49,146,0.68) 60%, rgba(142,42,158,0.58) 100%);z-index:1;"></div>
  <div class="container" style="position:relative;z-index:2;">
    <div class="grid grid-2" style="align-items:center;gap:48px;">
      <div class="reveal-left">
        <span style="display:inline-flex;align-items:center;gap:8px;padding:6px 14px;border-radius:999px;border:1px solid rgba(229,211,179,0.28);font-size:0.74rem;letter-spacing:0.12em;color:var(--gold);margin-bottom:22px;">
          ● ISO &amp; WHO-GMP CERTIFIED • GROWING BODY WITH WISDOM
        </span>
        <h1 style="color:#fff;margin-bottom:20px;">
          Botanical Science.<br>
          <span class="gold-italic">Timeless Radiance.</span>
        </h1>
        <p style="font-size:1.05rem;color:rgba(255,255,255,0.78);max-width:520px;margin-bottom:32px;">
          Discover clinical-grade skincare, DHT-blocker hair gloss sprays, Ayurvedic medicines &amp; daily nutrition crafted with pure botanical actives.
        </p>
        <div style="display:flex;gap:14px;flex-wrap:wrap;">
          <a href="<?= e(url('products.php')) ?>" class="btn btn-ivory"><?= e(t('btn_explore_products')) ?> →</a>
          <a href="<?= e(url('about.php')) ?>" class="btn btn-glass">▶ Watch Brand Story</a>
        </div>
      </div>

      <!-- 3 Floating Product Cards -->
      <div class="grid grid-3 reveal-right" style="gap:16px;align-items:center;">
        <div class="hero-float-card" style="margin-top:40px;">
          <img src="<?= e(url('uploads/products/hair-tone.jpg')) ?>" alt="Hair Tone Spray">
          <strong style="font-size:0.9rem;display:block;">Hair Tone Spray</strong>
          <span style="font-size:0.75rem;color:rgba(255,255,255,0.65);">DHT Blocker • Gloss</span>
        </div>
        <div class="hero-float-card" style="border-color:rgba(229,211,179,0.35);">
          <span style="display:inline-block;background:var(--forest-light);color:var(--gold);font-size:0.65rem;font-weight:700;padding:3px 10px;border-radius:999px;margin-bottom:8px;">BESTSELLER</span>
          <img src="<?= e(url('uploads/products/fruton.jpg')) ?>" alt="Fruton Multi Fruit">
          <strong style="font-size:0.95rem;display:block;">Fruton Multi Fruit</strong>
          <span style="font-size:0.75rem;color:var(--gold);">16 Fruit Extracts ★ 4.9</span>
        </div>
        <div class="hero-float-card" style="margin-bottom:40px;">
          <img src="<?= e(url('uploads/products/re-trim.jpg')) ?>" alt="Re-trim+ Care">
          <strong style="font-size:0.9rem;display:block;">Re-trim+ Care</strong>
          <span style="font-size:0.75rem;color:rgba(255,255,255,0.65);">Ayurvedic Wellness</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 2. Curated Collections: Holistic care for every ritual. -->
<section class="section section-ivory">
  <div class="container">
    <div class="grid grid-2" style="align-items:end;margin-bottom:42px;">
      <div class="reveal-left">
        <span class="eyebrow">CURATED COLLECTIONS</span>
        <h2>Holistic care for<br><span class="gold-italic" style="color:var(--forest);">every ritual.</span></h2>
      </div>
      <p class="reveal-right" style="color:var(--muted);max-width:460px;">
        Explore our science-backed botanical formulations designed to nourish skin, strengthen hair, and elevate daily vitality.
      </p>
    </div>

    <div class="grid grid-3">
      <?php
      $colImgs = [
        'uploads/products/fruton.jpg',
        'uploads/products/hair-tone.jpg',
        'uploads/products/re-trim.jpg',
        'assets/images/commitment-hands.png',
        'assets/images/hero-wellness.png',
        'uploads/products/fruton.jpg'
      ];
      foreach ($categories as $idx => $cat): ?>
        <a href="<?= e(url('category.php?slug=' . urlencode($cat['slug']))) ?>" class="collection-card reveal-up" style="background-image:url('<?= e(url($colImgs[$idx % 6])) ?>');">
          <div class="collection-card-content">
            <h3><?= e(tField($cat, 'name')) ?></h3>
            <p style="font-size:0.86rem;opacity:0.86;margin-bottom:10px;"><?= e(mb_strimwidth(tField($cat, 'description'), 0, 70, '...')) ?></p>
            <span style="font-size:0.82rem;color:var(--gold);font-weight:600;">Explore range →</span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 3. Dark Botanical Statement Band + 4 Glass Stat Cards -->
<section class="section section-forest">
  <div class="container">
    <div class="reveal-up" style="max-width:860px;margin-bottom:48px;">
      <span class="eyebrow" style="color:var(--gold);">GROWING BODY WITH WISDOM</span>
      <h2 style="color:#fff;margin-bottom:18px;">
        “At VR Forever India, we craft <span class="gold-italic">science-backed botanical wellness</span> for every Indian home.”
      </h2>
      <p style="color:rgba(255,255,255,0.75);max-width:640px;">
        Blending centuries-old Ayurvedic wisdom with modern clinical extraction, our formulations bridge pure nature and dermatological performance across Skincare, Haircare, Nutrition, and Personal Care.
      </p>
    </div>

    <div class="grid grid-3">
      <div class="forest-stat-card reveal-up"><div class="stat-num">100%</div><div style="font-size:0.88rem;opacity:0.8;">Natural Actives</div></div>
      <div class="forest-stat-card reveal-up"><div class="stat-num">500+</div><div style="font-size:0.88rem;opacity:0.8;">District Distributors</div></div>
      <div class="forest-stat-card reveal-up"><div class="stat-num">WHO</div><div style="font-size:0.88rem;opacity:0.8;">GMP Certified</div></div>
      <div class="forest-stat-card reveal-up"><div class="stat-num">4+</div><div style="font-size:0.88rem;opacity:0.8;">Regional Languages</div></div>
    </div>
  </div>
</section>

<!-- 4. Signature Bestsellers: Crafted for visible results. -->
<section class="section section-ivory">
  <div class="container">
    <div class="reveal-left" style="margin-bottom:32px;">
      <span class="eyebrow">SIGNATURE BESTSELLERS</span>
      <h2>Crafted for <span class="gold-italic" style="color:var(--forest);">visible results.</span></h2>
    </div>

    <div class="grid grid-3">
      <?php foreach ($featuredProducts as $prod): ?>
        <div class="cream-card reveal-up">
          <span class="cat-pill-badge"><?= e($prod['cat_' . getLang()] ?: $prod['cat_en']) ?></span>
          <div class="cream-card-img">
            <img src="<?= e(url($prod['main_image'] ?: 'assets/images/logo.png')) ?>" alt="<?= e(tField($prod, 'name')) ?>" loading="lazy">
          </div>
          <h4 style="font-size:0.98rem;margin-bottom:6px;"><?= e(tField($prod, 'name')) ?></h4>
          <p style="font-size:0.84rem;color:var(--muted);margin-bottom:14px;flex:1;"><?= e(mb_strimwidth(tField($prod, 'short_desc'), 0, 75, '...')) ?></p>
          <div style="display:flex;gap:8px;">
            <a href="<?= e(url('product.php?slug=' . urlencode($prod['slug']))) ?>" class="btn btn-outline btn-sm" style="flex:1;">Details</a>
            <button type="button" onclick="openEnquiryDrawer('<?= e(addslashes(tField($prod, 'name'))) ?>')" class="btn btn-primary btn-sm">Enquire</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. Common Queries Answered -->
<section class="section" style="background:var(--ivory-dark);">
  <div class="container">
    <div class="grid grid-2" style="align-items:start;gap:48px;">
      <div class="reveal-left">
        <span class="eyebrow">FAQ</span>
        <h2>Common Queries<br>Answered</h2>
      </div>
      <div class="reveal-right">
        <?php foreach ($faqs as $f): ?>
          <div style="padding:16px 0;border-bottom:1px solid var(--border);">
            <h4 style="margin-bottom:6px;font-size:1rem;"><?= e(tField($f, 'title')) ?></h4>
            <p style="font-size:0.9rem;color:var(--muted);"><?= e(tField($f, 'description')) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
