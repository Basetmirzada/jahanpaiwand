<?php
$adminPage = basename($_SERVER['PHP_SELF'], '.php');
$logoSrc   = '';
try {
    $__s = $pdo->prepare("SELECT value_en FROM settings WHERE setting_key='site_logo'");
    $__s->execute();
    $__row = $__s->fetch();
    if ($__row && $__row['value_en']) {
        $logoSrc = base_url('uploads/' . htmlspecialchars($__row['value_en']));
    }
} catch (Exception $e) { /* ignore */ }
if (!$logoSrc) $logoSrc = asset('images/logo.png');
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JahanPaiwand Admin — <?= ucfirst($adminPage) ?></title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="icon" type="image/x-icon" href="<?= asset('images/favicon.ico') ?>">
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
