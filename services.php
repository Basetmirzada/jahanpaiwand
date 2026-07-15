<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';

// ---- DETAIL VIEW ----
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id=? AND active=1");
    $stmt->execute([intval($_GET['id'])]);
    $service = $stmt->fetch();
    if (!$service) { header('Location: ' . base_url('services.php')); exit; }
    include 'includes/header.php';
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div style="font-size:3.5rem;margin-bottom:16px" aria-hidden="true"><?= htmlspecialchars($service['icon'] ?? '📋') ?></div>
    <h1><?= htmlspecialchars(t($service, 'title')) ?></h1>
    <p><?= htmlspecialchars(t($service, 'description')) ?></p>
  </div>
</section>
<section class="section">
  <div class="container-sm">
    <a href="<?= base_url('services.php') ?>" class="back-link">
      ← <?= $lang==='fa' ? 'بازگشت به خدمات' : 'Back to Services' ?>
    </a>
    <?php if ($service['image']): ?>
    <img src="<?= base_url('uploads/' . htmlspecialchars($service['image'])) ?>"
         alt="<?= htmlspecialchars(t($service, 'title')) ?>"
         style="width:100%;border-radius:16px;margin-bottom:36px;max-height:400px;object-fit:cover"
         loading="lazy">
    <?php endif; ?>
    <div class="detail-body">
      <?= nl2br(htmlspecialchars(t($service, 'detail') ?: t($service, 'description'))) ?>
    </div>
    <div style="margin-top:40px;display:flex;gap:14px;flex-wrap:wrap">
      <a href="<?= base_url('contact.php') ?>" class="btn btn-danger">
        <?= $lang==='fa' ? 'درخواست مشاوره' : 'Request Consultation' ?>
      </a>
      <a href="<?= base_url('services.php') ?>" class="btn btn-outline">
        <?= $lang==='fa' ? 'سایر خدمات' : 'Other Services' ?>
      </a>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; exit; }

// ---- LIST VIEW ----
$services = $pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort_order")->fetchAll();
include 'includes/header.php';
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang==='fa' ? 'خدمات ما' : 'Our Services' ?></div>
    <h1><?= $lang==='fa' ? 'راه‌حل‌های جامع مهاجرتی' : 'Comprehensive Immigration Solutions' ?></h1>
    <p><?= $lang==='fa' ? 'هر آنچه برای مهاجرت موفق نیاز دارید' : 'Everything you need for a successful immigration' ?></p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="cards-grid">
      <?php foreach ($services as $i => $s): ?>
      <article class="card reveal delay-<?= ($i % 3) + 1 ?>">
        <div class="card-icon" aria-hidden="true"><?= htmlspecialchars($s['icon'] ?? '📋') ?></div>
        <h3><?= htmlspecialchars(t($s, 'title')) ?></h3>
        <p><?= htmlspecialchars(t($s, 'description')) ?></p>
        <a href="<?= base_url('services.php?id=' . $s['id']) ?>" class="card-link">
          <?= $lang==='fa' ? 'بیشتر بخوانید' : 'Read More' ?> →
        </a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="cta-banner">
  <div class="container">
    <h2><?= $lang==='fa' ? 'سوالی دارید؟' : 'Have a Question?' ?></h2>
    <p><?= $lang==='fa' ? 'تیم ما آماده پاسخگویی است' : 'Our team is ready to help' ?></p>
    <a href="<?= base_url('contact.php') ?>" class="btn btn-outline-chalk">
      <?= $lang==='fa' ? 'تماس با ما' : 'Contact Us' ?>
    </a>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
