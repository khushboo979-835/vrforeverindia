<?php
require_once __DIR__ . '/includes/functions.php';
$db = getDB();
$slug = trim($_GET['slug'] ?? '');
$stmt = $db->prepare("SELECT * FROM categories WHERE slug = ? AND status = 1 LIMIT 1");
$stmt->execute([$slug]);
$category = $stmt->fetch();

if (!$category) {
    header('HTTP/1.0 404 Not Found');
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = tField($category, 'name');
$metaDesc = tField($category, 'description');
require_once __DIR__ . '/includes/header.php';

$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
$countStmt = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ? AND status = 1");
$countStmt->execute([$category['id']]);
$total = (int)$countStmt->fetchColumn();
$pg = paginate($total, $perPage, $page);

$prodStmt = $db->prepare("SELECT * FROM products WHERE category_id = ? AND status = 1 ORDER BY is_featured DESC, id DESC LIMIT ? OFFSET ?");
$prodStmt->bindValue(1, $category['id'], PDO::PARAM_INT);
$prodStmt->bindValue(2, $pg['per_page'], PDO::PARAM_INT);
$prodStmt->bindValue(3, $pg['offset'], PDO::PARAM_INT);
$prodStmt->execute();
$products = $prodStmt->fetchAll();
?>
<section class="aurora-bg" style="padding:130px 0 60px;color:#fff;">
  <div class="container">
    <span class="section-badge" style="background:rgba(255,255,255,0.14);color:#fff;"><?= $total ?> Products</span>
    <h1 style="color:#fff;margin-bottom:10px;"><?= e(tField($category, 'name')) ?></h1>
    <p style="opacity:0.88;max-width:620px;"><?= e(tField($category, 'description')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!empty($category['is_adult']) && empty($_SESSION['adult_ok'])): ?>
      <div id="adultGate" class="glass-card" style="max-width:560px;margin:0 auto;padding:36px;text-align:center;">
        <h3 style="margin-bottom:10px;"><?= e(t('adult_notice_title')) ?></h3>
        <p style="color:var(--muted);margin-bottom:22px;"><?= e(t('adult_notice_text')) ?></p>
        <button class="btn btn-primary" onclick="document.getElementById('adultGate').style.display='none';document.getElementById('catProducts').style.display='block';"><?= e(t('adult_notice_btn')) ?></button>
      </div>
      <div id="catProducts" style="display:none;">
    <?php else: ?>
      <div id="catProducts">
    <?php endif; ?>

      <div class="grid grid-3">
        <?php foreach ($products as $prod): ?>
          <div class="prod-card reveal-up" data-cursor="Explore">
            <div class="prod-visual">
              <div class="prod-blob"></div>
              <img src="<?= e(url($prod['main_image'] ?: 'assets/images/logo.png')) ?>" alt="<?= e(tField($prod, 'name')) ?>" loading="lazy">
            </div>
            <h3 style="margin:6px 0 8px;"><?= e(tField($prod, 'name')) ?></h3>
            <p style="color:var(--muted);font-size:0.9rem;margin-bottom:18px;flex:1;"><?= e(mb_strimwidth(tField($prod, 'short_desc'), 0, 95, '...')) ?></p>
            <div style="display:flex;gap:10px;">
              <a href="<?= e(url('product.php?slug=' . urlencode($prod['slug']))) ?>" class="btn btn-outline btn-sm" style="flex:1;"><?= e(t('btn_read_more')) ?></a>
              <button type="button" onclick="openEnquiryDrawer('<?= e(addslashes(tField($prod, 'name'))) ?>')" class="btn btn-primary btn-sm">Enquire</button>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
