<?php
header('Content-Type: application/xml; charset=utf-8');
require_once __DIR__ . '/includes/functions.php';
$db = getDB();
echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= e(url('index.php')) ?></loc></url>
  <url><loc><?= e(url('about.php')) ?></loc></url>
  <url><loc><?= e(url('leadership.php')) ?></loc></url>
  <url><loc><?= e(url('products.php')) ?></loc></url>
  <url><loc><?= e(url('distributor.php')) ?></loc></url>
  <url><loc><?= e(url('careers.php')) ?></loc></url>
  <url><loc><?= e(url('contact.php')) ?></loc></url>
  <?php
  $cats = $db->query("SELECT slug FROM categories WHERE status = 1")->fetchAll();
  foreach ($cats as $c) {
      echo '<url><loc>' . e(url('category.php?slug=' . urlencode($c['slug']))) . '</loc></url>';
  }
  $prods = $db->query("SELECT slug FROM products WHERE status = 1")->fetchAll();
  foreach ($prods as $p) {
      echo '<url><loc>' . e(url('product.php?slug=' . urlencode($p['slug']))) . '</loc></url>';
  }
  ?>
</urlset>
