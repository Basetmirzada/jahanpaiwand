<?php
$adminPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Raham Admin — <?= ucfirst($adminPage) ?></title>
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
<div class="admin-layout">
  <aside class="sidebar">
    <div class="sidebar-brand">
      <img src="<?= base_url('assets/images/logo.png') ?>" alt="Raham" style="height:48px;width:auto;mix-blend-mode:lighten;display:block;margin-bottom:4px">
      <span style="font-size:0.75rem;color:rgba(255,255,255,0.4);letter-spacing:1px;text-transform:uppercase">Admin Panel</span>
    </div>
    <nav class="sidebar-nav">
      <a href="<?= base_url('admin/index.php') ?>"     class="<?= $adminPage==='index'    ?'active':'' ?>"><span class="nav-icon">📊</span> Dashboard</a>
      <a href="<?= base_url('admin/news.php') ?>"      class="<?= $adminPage==='news'     ?'active':'' ?>"><span class="nav-icon">📰</span> News</a>
      <a href="<?= base_url('admin/services.php') ?>"  class="<?= $adminPage==='services' ?'active':'' ?>"><span class="nav-icon">⚙️</span> Services</a>
      <a href="<?= base_url('admin/countries.php') ?>" class="<?= $adminPage==='countries'?'active':'' ?>"><span class="nav-icon">🌍</span> Countries</a>
      <a href="<?= base_url('admin/contacts.php') ?>"  class="<?= $adminPage==='contacts' ?'active':'' ?>"><span class="nav-icon">📬</span> Contacts</a>
      <a href="<?= base_url('admin/settings.php') ?>"  class="<?= $adminPage==='settings' ?'active':'' ?>"><span class="nav-icon">🔧</span> Settings</a>
    </nav>
    <div class="sidebar-footer">
      <a href="<?= base_url('index.php') ?>" target="_blank">🌐 View Site</a><br><br>
      <a href="<?= base_url('admin/logout.php') ?>">🚪 Logout</a>
    </div>
  </aside>
  <div class="admin-main">
    <div class="admin-topbar">
      <h2><?= ucfirst($adminPage) ?></h2>
      <span>Welcome, <?= htmlspecialchars($_SESSION['admin_user'] ?? 'Admin') ?></span>
    </div>
    <div class="admin-content">
