<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$langSwitch  = ($lang === 'en') ? 'fa' : 'en';
$langLabel   = ($lang === 'en') ? 'فارسی' : 'English';
$logoSrc     = setting('site_logo') ? base_url('uploads/' . setting('site_logo')) : asset('images/logo.png');
$siteName    = setting('site_title') ?: ($lang === 'fa' ? 'جهان پیوند' : 'JahanPaiwand');
$pageTitle   = $currentPage === 'index' ? ($lang === 'fa' ? 'خانه' : 'Home') : ucfirst($currentPage);
// Hero pages start with transparent header; inner pages get solid
$isHeroPage  = ($currentPage === 'index');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= $lang === 'fa' ? 'خدمات حرفه‌ای مهاجرت و ویزا — جهان پیوند' : 'Professional immigration and visa consulting services — JahanPaiwand' ?>">
  <meta name="theme-color" content="#0A0B3D">
  <title><?= htmlspecialchars($siteName) ?> — <?= htmlspecialchars($pageTitle) ?></title>
  <!-- Favicon support -->
  <link rel="icon" type="image/x-icon" href="<?= asset('images/favicon.ico') ?>">
  <link rel="apple-touch-icon" href="<?= asset('images/logo.png') ?>">
  <!-- Fonts: Persian (Vazirmatn) + English (Plus Jakarta Sans) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Vazirmatn:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
  <?php if ($isRTL): ?>
  <link rel="stylesheet" href="<?= asset('css/rtl.css') ?>">
  <?php endif; ?>
</head>
<body class="<?= $isRTL ? 'rtl' : 'ltr' ?><?= !$isHeroPage ? ' page-solid' : '' ?>">

<header class="site-header<?= $isHeroPage ? ' transparent' : '' ?>" id="siteHeader" role="banner">
  <div class="container header-inner">

    <!-- Logo -->
    <a href="<?= base_url('index.php') ?>" class="logo" aria-label="<?= htmlspecialchars($siteName) ?> — <?= $lang === 'fa' ? 'صفحه اصلی' : 'Home' ?>">
      <img src="<?= htmlspecialchars($logoSrc) ?>"
           alt="<?= htmlspecialchars($siteName) ?>"
           class="logo-img"
           loading="eager"
           onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
      <span class="logo-fallback" aria-hidden="true">
        <span class="logo-fallback-icon">✈</span>
        <?= $lang === 'fa' ? 'جهان پیوند' : 'JahanPaiwand' ?>
      </span>
    </a>

    <!-- Navigation -->
    <nav class="main-nav" id="mainNav" aria-label="<?= $lang === 'fa' ? 'منوی اصلی' : 'Main navigation' ?>">
      <a href="<?= base_url('index.php') ?>"     class="<?= $currentPage === 'index'     ? 'active' : '' ?>"><?= $lang === 'fa' ? 'خانه'      : 'Home' ?></a>
      <a href="<?= base_url('services.php') ?>"  class="<?= $currentPage === 'services'  ? 'active' : '' ?>"><?= $lang === 'fa' ? 'خدمات'     : 'Services' ?></a>
      <a href="<?= base_url('countries.php') ?>" class="<?= $currentPage === 'countries' ? 'active' : '' ?>"><?= $lang === 'fa' ? 'کشورها'    : 'Countries' ?></a>
      <a href="<?= base_url('news.php') ?>"      class="<?= $currentPage === 'news'      ? 'active' : '' ?>"><?= $lang === 'fa' ? 'اخبار'     : 'News' ?></a>
      <a href="<?= base_url('about.php') ?>"     class="<?= $currentPage === 'about'     ? 'active' : '' ?>"><?= $lang === 'fa' ? 'درباره ما' : 'About' ?></a>
      <a href="<?= base_url('contact.php') ?>"   class="<?= $currentPage === 'contact'   ? 'active' : '' ?>"><?= $lang === 'fa' ? 'تماس'      : 'Contact' ?></a>
    </nav>

    <!-- Actions -->
    <div class="header-actions">
      <a href="?lang=<?= $langSwitch ?>" class="lang-btn" aria-label="Switch language to <?= $langSwitch === 'fa' ? 'Persian' : 'English' ?>">
        <?= $langLabel ?>
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="<?= $lang === 'fa' ? 'باز/بستن منو' : 'Toggle menu' ?>" aria-expanded="false" aria-controls="mainNav">
        &#9776;
      </button>
    </div>

  </div>
</header>
