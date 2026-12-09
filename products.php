<?php
$pageTitle = 'Products';
require_once __DIR__ . '/includes/header.php';
$db = getDB();

$q = trim($_GET['q'] ?? '');
$catFilter = (int)($_GET['category'] ?? 0);
$categories = $db->query("SELECT * FROM categories WHERE status = 1 ORDER BY sort_order ASC")->fetchAll();

$sql = "SELECT p.*, c.slug AS cat_slug, c.name_en AS cat_en, c.name_hi AS cat_hi, c.name_bn AS cat_bn, c.name_or AS cat_or
        FROM products p JOIN categories c ON c.id = p.category_id
        WHERE p.status = 1 AND c.status = 1";
$params = [];
if ($catFilter > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $catFilter;
}
if ($q !== '') {
    $sql .= " AND (p.name_en LIKE ? OR p.name_hi LIKE ? OR p.short_desc_en LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like; $params[] = $like; $params[] = $like;
}
$sql .= " ORDER BY p.is_featured DESC, p.id DESC";
$stmt = $db->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<section class="aurora-bg" style="padding:130px 0 60px;color:#fff;">
  <div class="container">
    <span class="section-badge" style="background:rgba(255,255,255,0.14);color:#fff;">6 Wellness Verticals</span>
    <h1 style="color:#fff;margin-bottom:10px;"><?= e(t('nav_products')) ?></h1>
    <p style="opacity:0.88;">Explore our complete range of GMP-certified healthcare & wellness formulations.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <form method="GET" class="glass-card" style="padding:18px 22px;margin-bottom:36px;display:flex;gap:14px;flex-wrap:wrap;align-items:center;">
      <input type="text" name="q" value="<?= e($q) ?>" placeholder="<?= e(t('lbl_search_products')) ?>" class="form-control" style="flex:1;min-width:220px;">
      <select name="category" class="form-control" style="width:auto;min-width:200px;">
        <option value="0"><?= e(t('lbl_all_categories')) ?></option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= $catFilter === (int)$c['id'] ? 'selected' : '' ?>><?= e(tField($c, 'name')) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Filter</button>
    </form>

    <?php if (empty($products)): ?>
      <div class="alert alert-error">No products found matching your criteria.</div>
    <?php else: ?>
      <div class="grid grid-3">
        <?php foreach ($products as $prod): ?>
          <div class="prod-card reveal-up" data-cursor="Explore">
            <?php if ($prod['is_featured']): ?><span class="prod-badge">Featured</span><?php endif; ?>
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
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
