<?php
$pageTitle = '404 — Page Not Found';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section" style="text-align:center;padding:100px 20px;">
  <div class="container">
    <h1 style="font-size:4rem;color:var(--primary-purple);margin-bottom:10px;">404</h1>
    <h2 style="margin-bottom:14px;">Page Not Found</h2>
    <p style="color:var(--muted);margin-bottom:26px;">The page you are looking for might have been moved or does not exist.</p>
    <a href="<?= e(url('index.php')) ?>" class="btn btn-primary">Back to Home</a>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
