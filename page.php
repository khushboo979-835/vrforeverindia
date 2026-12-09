<?php
require_once __DIR__ . '/includes/functions.php';
$slug = trim($_GET['slug'] ?? '');
$stmt = getDB()->prepare("SELECT * FROM pages WHERE slug = ? LIMIT 1");
$stmt->execute([$slug]);
$page = $stmt->fetch();

if (!$page) {
    header('HTTP/1.0 404 Not Found');
    require __DIR__ . '/404.php';
    exit;
}

$pageTitle = $page['meta_title'] ?: tField($page, 'title');
$metaDesc = $page['meta_description'] ?? '';
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner">
  <div class="container">
    <h1><?= e(tField($page, 'title')) ?></h1>
    <div class="breadcrumb"><a href="<?= e(url('index.php')) ?>"><?= e(t('nav_home')) ?></a> / <span><?= e(tField($page, 'title')) ?></span></div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="card card-body" style="line-height:1.8;">
      <?= tField($page, 'content') ?>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
