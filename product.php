<?php
require_once __DIR__ . '/includes/functions.php';
$db = getDB();
$slug = trim($_GET['slug'] ?? '');
$stmt = $db->prepare("SELECT p.*, c.slug AS cat_slug, c.name_en AS cat_en, c.name_hi AS cat_hi, c.name_bn AS cat_bn, c.name_or AS cat_or
                      FROM products p JOIN categories c ON c.id = p.category_id
                      WHERE p.slug = ? AND p.status = 1 LIMIT 1");
$stmt->execute([$slug]);
$product = $stmt->fetch();

if (!$product) {
    header('HTTP/1.0 404 Not Found');
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $product['meta_title'] ?: tField($product, 'name');
$metaDesc = $product['meta_description'] ?: tField($product, 'short_desc');
require_once __DIR__ . '/includes/header.php';

$specsStmt = $db->prepare("SELECT * FROM product_specs WHERE product_id = ? ORDER BY sort_order ASC");
$specsStmt->execute([$product['id']]);
$specs = $specsStmt->fetchAll();

$relStmt = $db->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? AND status = 1 LIMIT 3");
$relStmt->execute([$product['category_id'], $product['id']]);
$related = $relStmt->fetchAll();
?>
<section class="section section-soft" style="padding-top:130px;position:relative;overflow:hidden;">
  <div class="outlined-bg-text" style="top:90px;left:4%;"><?= e(strtoupper(tField($product, 'name'))) ?></div>
  <div class="container" style="position:relative;z-index:1;">
    <div class="grid grid-2" style="align-items:center;gap:48px;">
      <div style="text-align:center;">
        <div class="glass-card float-slow" style="padding:36px;display:inline-block;background:#fff;">
          <img src="<?= e(url($product['main_image'] ?: 'assets/images/logo.png')) ?>" alt="<?= e(tField($product, 'name')) ?>" style="max-height:420px;margin:0 auto;object-fit:contain;">
        </div>
      </div>

      <div>
        <span class="section-badge"><?= e($product['cat_' . getLang()] ?: $product['cat_en']) ?></span>
        <h1 style="font-size:clamp(2rem,4vw,3.2rem);margin-bottom:14px;"><?= e(tField($product, 'name')) ?></h1>
        <p style="color:var(--muted);font-size:1.08rem;margin-bottom:20px;"><?= e(tField($product, 'short_desc')) ?></p>
        <div style="margin-bottom:24px;line-height:1.8;"><?= nl2br(e(tField($product, 'description'))) ?></div>

        <?php if ($benefits = tField($product, 'benefits')): ?>
          <div class="bento-tile" style="margin-bottom:22px;">
            <h4 style="margin-bottom:10px;color:var(--accent-green);">✓ <?= e(t('lbl_benefits')) ?></h4>
            <ul style="padding-left:18px;list-style:disc;">
              <?php foreach (explode("\n", $benefits) as $b): if (trim($b)): ?>
                <li><?= e(trim($b)) ?></li>
              <?php endif; endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php if ($usage = tField($product, 'usage')): ?>
          <p style="margin-bottom:26px;"><strong><?= e(t('lbl_usage')) ?>:</strong> <?= e($usage) ?></p>
        <?php endif; ?>

        <button type="button" onclick="openEnquiryDrawer('<?= e(addslashes(tField($product, 'name'))) ?>')" class="btn btn-primary"><?= e(t('btn_enquire_now')) ?> →</button>
      </div>
    </div>

    <?php if (!empty($specs)): ?>
      <div class="bento-tile" style="margin-top:48px;">
        <h3 style="margin-bottom:16px;"><?= e(t('lbl_specifications')) ?></h3>
        <table style="width:100%;border-collapse:collapse;">
          <?php foreach ($specs as $sp): ?>
            <tr style="border-bottom:1px solid var(--border);">
              <th style="text-align:left;padding:12px 16px;width:35%;color:var(--deep-indigo);"><?= e(tField($sp, 'spec_key')) ?></th>
              <td style="padding:12px 16px;"><?= e(tField($sp, 'spec_val')) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
