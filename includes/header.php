<?php
require_once __DIR__ . '/functions.php';
$currentLang = getLang();
$companyName = getSetting('company_name', 'VR Forever India Pvt. Ltd.');
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $companyName : getSetting('meta_title', $companyName);
$metaDesc = $metaDesc ?? getSetting('meta_description', '');

$fontUrl = 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Inter:wght@400;500;600;700&display=swap';
if ($currentLang === 'hi') {
    $fontUrl = 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;1,500&family=Inter:wght@400;500;600&family=Noto+Sans+Devanagari:wght@400;600;700&display=swap';
} elseif ($currentLang === 'bn') {
    $fontUrl = 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;1,500&family=Inter:wght@400;500;600&family=Noto+Sans+Bengali:wght@400;600;700&display=swap';
} elseif ($currentLang === 'or') {
    $fontUrl = 'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;1,500&family=Inter:wght@400;500;600&family=Noto+Sans+Oriya:wght@400;600;700&display=swap';
}
?>
<!DOCTYPE html>
<html lang="<?= e($currentLang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($metaDesc) ?>">
  <link rel="icon" href="<?= e(url(getSetting('favicon', 'assets/images/favicon.png'))) ?>" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="<?= e($fontUrl) ?>" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(url('assets/css/base.css')) ?>">
  <link rel="stylesheet" href="<?= e(url('assets/css/animations.css')) ?>">
  <link rel="stylesheet" href="<?= e(url('assets/css/components.css')) ?>">
</head>
<body>
  <div class="scroll-progress" id="scrollProgress"></div>

  <header class="site-header" id="siteHeader">
    <div class="nav-inner">
      <a href="<?= e(url('index.php')) ?>" class="brand-logo">
        <img src="<?= e(url(getSetting('logo', 'assets/images/logo.png'))) ?>" alt="<?= e($companyName) ?>">
        <div class="brand-text">
          <strong>VR Forever</strong>
          <span>India Pvt. Ltd.</span>
        </div>
      </a>

      <nav class="nav-menu" id="navMenu">
        <a href="<?= e(url('products.php')) ?>"><?= e(t('nav_products')) ?></a>
        <a href="<?= e(url('about.php')) ?>"><?= e(t('nav_about')) ?></a>
        <a href="<?= e(url('leadership.php')) ?>"><?= e(t('nav_leadership')) ?></a>
        <a href="<?= e(url('distributor.php')) ?>"><?= e(t('nav_distributor')) ?></a>
        <a href="<?= e(url('careers.php')) ?>"><?= e(t('nav_careers')) ?></a>
        <a href="<?= e(url('contact.php')) ?>"><?= e(t('nav_contact')) ?></a>
      </nav>

      <div class="nav-right">
        <div class="lang-pill">
          <a href="?lang=en" class="<?= $currentLang === 'en' ? 'active' : '' ?>">EN</a>
          <a href="?lang=hi" class="<?= $currentLang === 'hi' ? 'active' : '' ?>">हिं</a>
          <a href="?lang=bn" class="<?= $currentLang === 'bn' ? 'active' : '' ?>">বাং</a>
          <a href="?lang=or" class="<?= $currentLang === 'or' ? 'active' : '' ?>">ଓଡ଼ି</a>
        </div>
        <a href="<?= e(url('distributor.php#distributor-form')) ?>" class="btn btn-primary btn-sm"><?= e(t('btn_become_distributor')) ?> →</a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle Menu">☰</button>
      </div>
    </div>
  </header>
  <main>
