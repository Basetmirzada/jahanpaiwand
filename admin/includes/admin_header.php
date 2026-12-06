<?php
$adminPage = basename($_SERVER['PHP_SELF'], '.php');
/* Use logo_admin if set, fall back to site_logo, then fallback text */
$logoSrc   = '';
try {
    $__stmt = $pdo->query("SELECT setting_key, value_en FROM settings WHERE setting_key IN ('logo_admin','site_logo','favicon')");
    $__logos = [];
    foreach ($__stmt->fetchAll() as $__r) $__logos[$__r['setting_key']] = $__r['value_en'];
    $__key = !empty($__logos['logo_admin']) ? 'logo_admin' : 'site_logo';
    if (!empty($__logos[$__key])) $logoSrc = base_url('uploads/' . $__logos[$__key]);
    // Dynamic favicon
    $__fav = $__logos['favicon'] ?? '';
} catch (Exception $e) { $__fav = ''; }
if (!$logoSrc) $logoSrc = asset('images/jahan-paiwand-logo.webp');
$__favHref = $__fav ? base_url('uploads/' . $__fav) : asset('images/favicon.svg');
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JahanPaiwand Admin — <?= ucfirst($adminPage) ?></title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="icon" type="image/svg+xml" href="<?= $__favHref ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
<div class="admin-layout">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar" id="adminSidebar" role="navigation" aria-label="Admin navigation">
    <div class="sidebar-brand">
      <img src="<?= $logoSrc ?>"
           alt="JahanPaiwand"
           class="brand-logo"
           onerror="this.style.display='none'">
      <span class="brand-name">Admin Panel</span>
    </div>
    <nav class="sidebar-nav">
      <a href="<?= base_url('admin/index.php') ?>"     class="<?= $adminPage === 'index'     ? 'active' : '' ?>"><span class="nav-icon">📊</span> Dashboard</a>
      <a href="<?= base_url('admin/news.php') ?>"      class="<?= $adminPage === 'news'      ? 'active' : '' ?>"><span class="nav-icon">📰</span> News</a>
      <a href="<?= base_url('admin/services.php') ?>"  class="<?= $adminPage === 'services'  ? 'active' : '' ?>"><span class="nav-icon">⚙️</span> Services</a>
      <a href="<?= base_url('admin/countries.php') ?>" class="<?= $adminPage === 'countries' ? 'active' : '' ?>"><span class="nav-icon">🌍</span> Countries</a>
      <a href="<?= base_url('admin/contacts.php') ?>"  class="<?= $adminPage === 'contacts'  ? 'active' : '' ?>"><span class="nav-icon">📬</span> Contacts</a>
      <a href="<?= base_url('admin/settings.php') ?>"  class="<?= $adminPage === 'settings'  ? 'active' : '' ?>"><span class="nav-icon">🔧</span> Settings</a>
    </nav>
    <div class="sidebar-footer">
      <a href="<?= base_url('index.php') ?>" target="_blank" rel="noopener">🌐 View Site</a>
      <a href="<?= base_url('admin/logout.php') ?>">🚪 Logout</a>
    </div>
  </aside>

  <!-- ===== MAIN ===== -->
  <div class="admin-main">
    <div class="admin-topbar">
      <h2><?= ucfirst($adminPage) ?></h2>
      <span>Welcome, <?= htmlspecialchars($_SESSION['admin_user'] ?? 'Admin') ?></span>
    </div>
    <div class="admin-content">
