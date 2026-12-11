<?php
require_once __DIR__ . '/includes/header.php';
$db = getDB();

$categories = $db->query("SELECT * FROM categories WHERE status = 1 ORDER BY sort_order ASC LIMIT 4")->fetchAll();
$featuredProducts = $db->query("SELECT p.*, c.name_en AS cat_en, c.name_hi AS cat_hi, c.name_bn AS cat_bn, c.name_or AS cat_or FROM products p JOIN categories c ON c.id = p.category_id WHERE p.status = 1 AND p.is_featured = 1 ORDER BY p.id DESC LIMIT 4")->fetchAll();
$faqs = $db->query("SELECT * FROM distributor_content WHERE content_type = 'faq' AND status = 1 ORDER BY sort_order ASC LIMIT 4")->fetchAll();
?>

<!-- 1. Full-Bleed Editorial Hero + 4 Overlapping Cream Cards -->
<section style="position:relative;min-height:92vh;background:linear-gradient(rgba(18,8,42,0.32),rgba(18,8,42,0.45)),url('<?= e(url('assets/images/hero-wellness.png')) ?>') center/cover no-repeat;display:flex;align-items:center;justify-content:center;text-align:center;color:#fff;padding:140px 20px 180px;">
  <div class="container reveal-up">
    <h1 style="color:#fff;max-width:780px;margin:0 auto 18px;">Wellness at its finest</h1>
    <p style="font-size:1.1rem;opacity:0.92;max-width:540px;margin:0 auto 28px;">VR Forever India Pvt. Ltd. — Growing Body With Wisdom through ISO &amp; WHO-GMP certified healthcare &amp; personal care.</p>
    <a href="<?= e(url('products.php')) ?>" class="btn btn-primary"><?= e(t('btn_explore_products')) ?> →</a>
  </div>
</section>

<div class="container" style="margin-top:-120px;position:relative;z-index:10;margin-bottom:40px;">
  <div class="grid grid-4">
    <?php
    $heroImgs = ['uploads/products/fruton.jpg', 'uploads/products/hair-tone.jpg', 'uploads/products/re-trim.jpg', 'assets/images/logo.png'];
    foreach ($categories as $idx => $cat): ?>
      <a href="<?= e(url('category.php?slug=' . urlencode($cat['slug']))) ?>" class="cream-card reveal-up">
        <span style="font-size:0.82rem;font-weight:600;color:var(--text);"><?= e(tField($cat, 'name')) ?></span>
        <div class="cream-card-img">
          <img src="<?= e(url($heroImgs[$idx % 4])) ?>" alt="<?= e(tField($cat, 'name')) ?>" loading="lazy">
        </div>
        <span style="font-size:0.8rem;color:var(--muted);">Explore range →</span>
      </a>
    <?php endforeach; ?>
  </div>
</div>

<!-- 2. Editorial Statement + Floating Bottle (Left & Right Animations) -->
<section class="section">
  <div class="container" style="text-align:center;max-width:960px;">
    <h2 class="reveal-up" style="margin-bottom:48px;">
      At VR Forever India, we are dedicated to providing exceptional wellness products and ensuring customer satisfaction.
    </h2>
    <div class="grid grid-3" style="align-items:center;text-align:left;gap:32px;">
      <div class="reveal-left">
        <span class="num-badge">01</span>
        <h4 style="margin-bottom:6px;">Growing Body With Wisdom</h4>
        <p style="font-size:0.9rem;color:var(--muted);">ISO &amp; WHO-GMP certified formulations across Nutrition, Ayurvedic, Skin Care &amp; Personal Care.</p>
      </div>
      <div class="reveal-up" style="text-align:center;">
        <img src="<?= e(url('uploads/products/hair-tone.jpg')) ?>" alt="Hair Tone" style="max-height:300px;margin:0 auto;border-radius:18px;">
      </div>
      <div class="reveal-right">
        <span class="num-badge">02</span>
        <h4 style="margin-bottom:6px;">Pan-India Partner Network</h4>
        <p style="font-size:0.9rem;color:var(--muted);">Empowering distributors and families nationwide with trusted, cost-effective healthcare.</p>
      </div>
    </div>
  </div>
</section>

<!-- 3. Warm Cream Split Section: Our Commitment to Customer -->
<section class="section section-cream">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;gap:48px;">
      <div class="reveal-left">
        <img src="<?= e(url('assets/images/commitment-hands.png')) ?>" alt="VR Forever Commitment" style="border-radius:24px;max-height:440px;margin:0 auto;">
      </div>
      <div class="reveal-right">
        <h2 style="margin-bottom:32px;">Our Commitment<br>to Customer</h2>
        <div class="grid grid-3" style="gap:20px;">
          <div>
            <span class="num-badge">01</span>
            <p style="font-size:0.88rem;color:var(--muted);">Personalized wellness solutions crafted with pure botanical &amp; clinical extracts.</p>
          </div>
          <div>
            <span class="num-badge">02</span>
            <p style="font-size:0.88rem;color:var(--muted);">Trusted pan-India distributor network ready to serve every district.</p>
          </div>
          <div>
            <span class="num-badge">03</span>
            <p style="font-size:0.88rem;color:var(--muted);">Committed to quality, charity, user satisfaction &amp; social responsibility.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. Product Carousel / Grid: Experience the Essence of True Wellness -->
<section class="section">
  <div class="container">
    <div style="display:flex;justify-content:space-between;align-items:flex-end;margin-bottom:36px;flex-wrap:wrap;gap:16px;">
      <h2 class="reveal-left">Experience the Essence<br>of True Wellness.</h2>
      <a href="<?= e(url('products.php')) ?>" class="btn btn-outline btn-sm reveal-right"><?= e(t('btn_view_all')) ?> →</a>
    </div>
    <div class="grid grid-4">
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
            <button type="button" onclick="openEnquiryDrawer('<?= e(addslashes(tField($prod, 'name'))) ?>')" class="btn btn-dark btn-sm">Enquire</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. Discover the Wellness Within -->
<section class="section" style="padding-top:20px;">
  <div class="container">
    <div class="grid grid-2" style="align-items:center;gap:48px;">
      <div class="reveal-left">
        <img src="<?= e(url('uploads/products/re-trim.jpg')) ?>" alt="Re-trim+" style="border-radius:24px;background:var(--cream);padding:24px;max-height:440px;margin:0 auto;">
      </div>
      <div class="reveal-right">
        <h2 style="margin-bottom:30px;">Discover the<br>Wellness Within</h2>
        <div class="grid grid-2" style="gap:24px;">
          <div>
            <span class="num-badge">01</span>
            <h4 style="margin-bottom:4px;font-size:0.95rem;">Ethical Sourcing</h4>
            <p style="font-size:0.86rem;color:var(--muted);">Certified natural herbs and fruit extracts sourced responsibly.</p>
          </div>
          <div>
            <span class="num-badge">02</span>
            <h4 style="margin-bottom:4px;font-size:0.95rem;">Expert Formulations</h4>
            <p style="font-size:0.86rem;color:var(--muted);">ISO &amp; WHO-GMP compliant manufacturing with strict quality control.</p>
          </div>
          <div>
            <span class="num-badge">03</span>
            <h4 style="margin-bottom:4px;font-size:0.95rem;">Zero Compromise</h4>
            <p style="font-size:0.86rem;color:var(--muted);">Every batch verified from raw material inception to final packing.</p>
          </div>
          <div>
            <span class="num-badge">04</span>
            <h4 style="margin-bottom:4px;font-size:0.95rem;">CSR Initiatives</h4>
            <p style="font-size:0.86rem;color:var(--muted);">FAM (Fight Against Malnutrition) &amp; Grahak Kal Ke, Chalo Samhal Ke.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 6. Common Queries Answered (FAQ) -->
<section class="section section-cream">
  <div class="container">
    <div class="grid grid-2" style="align-items:start;gap:48px;">
      <div class="reveal-left">
        <h2>Common Queries<br>Answered</h2>
      </div>
      <div class="reveal-right">
        <?php foreach ($faqs as $f): ?>
          <div style="padding:18px 0;border-bottom:1px solid var(--border);">
            <h4 style="margin-bottom:6px;font-size:1rem;"><?= e(tField($f, 'title')) ?></h4>
            <p style="font-size:0.9rem;color:var(--muted);"><?= e(tField($f, 'description')) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
