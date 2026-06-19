<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$langSwitch  = ($lang === 'en') ? 'fa' : 'en';
$langLabel   = ($lang === 'en') ? 'فارسی' : 'English';
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars(setting('site_title')) ?> — <?= ucfirst($currentPage === 'index' ? ($lang==='fa'?'خانه':'Home') : $currentPage) ?></title>
  <!-- Persian font: Vazirmatn -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <!-- English font: Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/main.css') ?>">
  <?php if ($isRTL): ?>
  <link rel="stylesheet" href="<?= asset('css/rtl.css') ?>">
  <?php endif; ?>
</head>
<body class="<?= $isRTL ? 'rtl' : 'ltr' ?>">

<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <a href="<?= base_url('index.php') ?>" class="logo">
      <img src="<?= asset('images/logo.png') ?>"
           alt="Raham Travel Agency"
           class="logo-img"
           onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
      <span class="logo-fallback" style="display:none;align-items:center;gap:8px;color:#fff;font-size:1.4rem;font-weight:900">
        <span style="color:var(--flare);font-size:1.8rem">✈</span> Raham
      </span>
    </a>
    <nav class="main-nav" id="mainNav">
      <a href="<?= base_url('index.php') ?>"     class="<?= $currentPage==='index'     ?'active':'' ?>"><?= $lang==='fa'?'خانه':'Home' ?></a>
      <a href="<?= base_url('services.php') ?>"  class="<?= $currentPage==='services'  ?'active':'' ?>"><?= $lang==='fa'?'خدمات':'Services' ?></a>
      <a href="<?= base_url('countries.php') ?>" class="<?= $currentPage==='countries' ?'active':'' ?>"><?= $lang==='fa'?'کشورها':'Countries' ?></a>
      <a href="<?= base_url('news.php') ?>"      class="<?= $currentPage==='news'      ?'active':'' ?>"><?= $lang==='fa'?'اخبار':'News' ?></a>
      <a href="<?= base_url('about.php') ?>"     class="<?= $currentPage==='about'     ?'active':'' ?>"><?= $lang==='fa'?'درباره ما':'About' ?></a>
      <a href="<?= base_url('contact.php') ?>"   class="<?= $currentPage==='contact'   ?'active':'' ?>"><?= $lang==='fa'?'تماس':'Contact' ?></a>
    </nav>
    <div class="header-actions">
      <a href="?lang=<?= $langSwitch ?>" class="lang-btn"><?= $langLabel ?></a>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle menu">&#9776;</button>
    </div>
  </div>
</header>
