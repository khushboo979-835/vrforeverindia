<?php
require_once __DIR__ . '/functions.php';
$currentLang = getLang();
$companyName = getSetting('company_name', 'VR Forever India Pvt. Ltd.');
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $companyName : getSetting('meta_title', $companyName);
$metaDesc = $metaDesc ?? getSetting('meta_description', '');
$currentPath = basename($_SERVER['PHP_SELF']);

$fontUrl = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap';
if ($currentLang === 'hi') {
    $fontUrl = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Noto+Sans+Devanagari:wght@400;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap';
} elseif ($currentLang === 'bn') {
    $fontUrl = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Noto+Sans+Bengali:wght@400;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap';
} elseif ($currentLang === 'or') {
    $fontUrl = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Noto+Sans+Oriya:wght@400;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap';
}

$navCats = [];
try {
    $navCats = getDB()->query("SELECT slug, name_en, name_hi, name_bn, name_or FROM categories WHERE status = 1 ORDER BY sort_order ASC LIMIT 6")->fetchAll();
} catch (Throwable $e) {}
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($metaDesc) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($metaDesc) ?>">
  <meta property="og:image" content="<?= e(url(getSetting('logo', 'assets/images/logo.png'))) ?>">
  <link rel="icon" href="<?= e(url(getSetting('favicon', 'assets/images/favicon.png'))) ?>" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="<?= e($fontUrl) ?>" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <link rel="stylesheet" href="<?= e(url('assets/css/base.css')) ?>">
  <link rel="stylesheet" href="<?= e(url('assets/css/animations.css')) ?>">
  <link rel="stylesheet" href="<?= e(url('assets/css/components.css')) ?>">
</head>
<body>
  <div class="scroll-progress" id="scrollProgress"></div>
  <div class="custom-cursor-dot" id="cursorDot"></div>
  <div class="custom-cursor-ring" id="cursorRing"></div>

  <div class="preloader" id="preloader">
    <?php @readfile(ROOT_PATH . '/assets/svg/logo-draw.svg'); ?>
    <div class="preloader-pct" id="preloaderPct">0%</div>
  </div>

  <header class="site-header" id="siteHeader">
    <div class="nav-inner">
      <a href="<?= e(url('index.php')) ?>" class="brand-logo">
        <img src="<?= e(url(getSetting('logo', 'assets/images/logo.png'))) ?>" alt="<?= e($companyName) ?>">
      </a>

      <nav class="nav-menu" id="navMenu">
        <a href="<?= e(url('index.php')) ?>" class="<?= $currentPath === 'index.php' ? 'active' : '' ?>"><?= e(t('nav_home')) ?></a>
        <a href="<?= e(url('about.php')) ?>" class="<?= $currentPath === 'about.php' ? 'active' : '' ?>"><?= e(t('nav_about')) ?></a>
        <a href="<?= e(url('leadership.php')) ?>" class="<?= $currentPath === 'leadership.php' ? 'active' : '' ?>"><?= e(t('nav_leadership')) ?></a>
        <div class="has-mega">
          <a href="<?= e(url('products.php')) ?>" class="<?= in_array($currentPath, ['products.php', 'category.php', 'product.php']) ? 'active' : '' ?>"><?= e(t('nav_products')) ?> ▾</a>
          <div class="mega-menu">
            <?php foreach ($navCats as $nc): ?>
              <a href="<?= e(url('category.php?slug=' . urlencode($nc['slug']))) ?>" class="mega-item">
                <span>🌿</span>
                <div>
                  <strong style="display:block;font-size:0.9rem;color:var(--deep-indigo);"><?= e(tField($nc, 'name')) ?></strong>
                  <span style="font-size:0.76rem;color:var(--muted);">Explore range →</span>
                </div>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
        <a href="<?= e(url('distributor.php')) ?>" class="<?= $currentPath === 'distributor.php' ? 'active' : '' ?>"><?= e(t('nav_distributor')) ?></a>
        <a href="<?= e(url('careers.php')) ?>" class="<?= in_array($currentPath, ['careers.php', 'career-apply.php']) ? 'active' : '' ?>"><?= e(t('nav_careers')) ?></a>
        <a href="<?= e(url('contact.php')) ?>" class="<?= $currentPath === 'contact.php' ? 'active' : '' ?>"><?= e(t('nav_contact')) ?></a>
      </nav>

      <div class="nav-right">
        <div class="lang-pill">
          <a href="?lang=en" class="<?= $currentLang === 'en' ? 'active' : '' ?>">EN</a>
          <a href="?lang=hi" class="<?= $currentLang === 'hi' ? 'active' : '' ?>">हिं</a>
          <a href="?lang=bn" class="<?= $currentLang === 'bn' ? 'active' : '' ?>">বাং</a>
          <a href="?lang=or" class="<?= $currentLang === 'or' ? 'active' : '' ?>">ଓଡ଼ି</a>
        </div>
        <a href="<?= e(url('distributor.php#distributor-form')) ?>" class="btn btn-primary btn-sm"><?= e(t('btn_become_distributor')) ?></a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu">☰</button>
      </div>
    </div>
  </header>
  <main>
