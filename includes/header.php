<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
// Handle clean URL routing: if REQUEST_URI is /home or /services etc.
$requestUri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$requestPage = basename($requestUri, '.php');
if ($requestPage === 'home' || $requestUri === 'jahanpaiwand' || $requestUri === 'jahanpaiwand/' || $requestUri === '' || str_ends_with($requestUri, '/jahanpaiwand')) {
    $currentPage = 'index';
} elseif (in_array($requestPage, ['services','countries','news','about','contact'])) {
    $currentPage = $requestPage;
} elseif (str_starts_with($requestUri, 'jahanpaiwand/')) {
    $sub = substr($requestUri, strlen('jahanpaiwand/'));
    $sub = basename($sub, '.php');
    if (in_array($sub, ['services','countries','news','about','contact'])) {
        $currentPage = $sub;
    }
}

$langSwitch  = ($lang === 'en') ? 'fa' : 'en';
$langLabel   = ($lang === 'en') ? 'فارسی' : 'English';
$siteName    = setting('site_title') ?: ($lang === 'fa' ? 'جهان پیوند' : 'JahanPaiwand');
$pageTitle   = $currentPage === 'index' ? ($lang === 'fa' ? 'خانه' : 'Home') : ucfirst($currentPage);
$isHeroPage  = ($currentPage === 'index');

// Dynamic logo logic: prefer logo_white for dark header (all pages), fall back to site_logo
$_logoWhite  = setting('logo_white');
$_logoPrimary= setting('site_logo');
$_logoMobile = setting('logo_mobile');
$_favicon    = setting('favicon');

// Header always has dark background, so use white logo when available
$logoSrc     = $_logoWhite  ? base_url('uploads/' . $_logoWhite)
             : ($_logoPrimary ? base_url('uploads/' . $_logoPrimary)
             : asset('images/logo.png'));
// Mobile: use logo_mobile variant if set
$logoSrcMobile = $_logoMobile ? base_url('uploads/' . $_logoMobile) : $logoSrc;
// Favicon: dynamic or fallback
$favHref     = $_favicon ? base_url('uploads/' . $_favicon) : asset('images/favicon.ico');

// SEO
$seoDesc     = setting('seo_description') ?: ($lang === 'fa' ? 'خدمات حرفه‌ای مشاوره مهاجرت و ویزا — جهان پیوند' : 'Professional immigration and visa consulting services — JahanPaiwand');
$seoKeywords = setting('seo_keywords') ?: 'immigration, visa, consulting, JahanPaiwand';
$seoOgImage  = setting('seo_og_image') ? base_url('uploads/' . setting('seo_og_image')) : asset('images/logo.png');
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= htmlspecialchars($seoDesc) ?>">
  <meta name="keywords" content="<?= htmlspecialchars($seoKeywords) ?>">
  <meta name="theme-color" content="#0A0B3D">
  <!-- Open Graph -->
  <meta property="og:title" content="<?= htmlspecialchars($siteName) ?> — <?= htmlspecialchars($pageTitle) ?>">
  <meta property="og:description" content="<?= htmlspecialchars($seoDesc) ?>">
  <meta property="og:image" content="<?= htmlspecialchars($seoOgImage) ?>">
  <meta property="og:type" content="website">
  <title><?= htmlspecialchars($siteName) ?> — <?= htmlspecialchars($pageTitle) ?></title>
  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= $favHref ?>">
  <link rel="apple-touch-icon" href="<?= $favHref ?>">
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
    <a href="<?= base_url('') ?>" class="logo" aria-label="<?= htmlspecialchars($siteName) ?> — <?= $lang === 'fa' ? 'صفحه اصلی' : 'Home' ?>">
      <?php if ($_logoWhite || $_logoPrimary): ?>
        <!-- Desktop logo -->
        <img src="<?= htmlspecialchars($logoSrc) ?>"
             alt="<?= htmlspecialchars($siteName) ?>"
             class="logo-img logo-desktop"
             loading="eager"
             onerror="this.style.display='none';document.querySelector('.logo-fallback').style.display='flex'">
        <!-- Mobile logo: show only if a dedicated mobile variant exists -->
        <?php if ($_logoMobile && $logoSrcMobile !== $logoSrc): ?>
        <img src="<?= htmlspecialchars($logoSrcMobile) ?>"
             alt="<?= htmlspecialchars($siteName) ?>"
             class="logo-img logo-mobile-img"
             loading="eager"
             onerror="this.style.display='none'">
        <?php endif; ?>
      <?php endif; ?>
      <!-- Text fallback (shown when no logo file is set, or image fails to load) -->
      <span class="logo-fallback" style="<?= ($_logoWhite || $_logoPrimary) ? 'display:none' : '' ?>" aria-hidden="<?= ($_logoWhite || $_logoPrimary) ? 'true' : 'false' ?>">
        <span class="logo-fallback-icon">✈</span>
        <?= $lang === 'fa' ? 'جهان پیوند' : 'JahanPaiwand' ?>
      </span>
    </a>

    <!-- Navigation with clean URLs -->
    <nav class="main-nav" id="mainNav" aria-label="<?= $lang === 'fa' ? 'منوی اصلی' : 'Main navigation' ?>">
      <a href="<?= base_url('home') ?>"        class="<?= $currentPage === 'index'    ? 'active' : '' ?>"><?= $lang === 'fa' ? 'خانه'      : 'Home' ?></a>
      <a href="<?= base_url('services') ?>"    class="<?= $currentPage === 'services'  ? 'active' : '' ?>"><?= $lang === 'fa' ? 'خدمات'     : 'Services' ?></a>
      <a href="<?= base_url('countries') ?>"   class="<?= $currentPage === 'countries' ? 'active' : '' ?>"><?= $lang === 'fa' ? 'کشورها'    : 'Countries' ?></a>
      <a href="<?= base_url('news') ?>"        class="<?= $currentPage === 'news'      ? 'active' : '' ?>"><?= $lang === 'fa' ? 'اخبار'     : 'News' ?></a>
      <a href="<?= base_url('about') ?>"       class="<?= $currentPage === 'about'     ? 'active' : '' ?>"><?= $lang === 'fa' ? 'درباره ما' : 'About' ?></a>
      <a href="<?= base_url('contact') ?>"     class="<?= $currentPage === 'contact'   ? 'active' : '' ?>"><?= $lang === 'fa' ? 'تماس'      : 'Contact' ?></a>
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
