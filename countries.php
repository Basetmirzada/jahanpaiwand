<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';

$flags = ['Austria'=>'🇦🇹','Germany'=>'🇩🇪','Turkey'=>'🇹🇷','Iran'=>'🇮🇷'];

// ---- DETAIL VIEW ----
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM countries WHERE id=? AND active=1");
    $stmt->execute([intval($_GET['id'])]);
    $country = $stmt->fetch();
    if (!$country) { header('Location: ' . base_url('countries.php')); exit; }
    $flag = $flags[$country['name_en']] ?? '🌍';
    $related = $pdo->prepare("SELECT * FROM countries WHERE active=1 AND id != ? LIMIT 3");
    $related->execute([$country['id']]);
    $related = $related->fetchAll();
    include 'includes/header.php';
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div style="font-size:5rem;margin-bottom:12px" aria-hidden="true"><?= $flag ?></div>
    <h1><?= htmlspecialchars(t($country, 'name')) ?></h1>
    <p><?= $lang==='fa' ? 'اطلاعات ویزا و مهاجرت' : 'Visa & Immigration Information' ?></p>
  </div>
</section>
<section class="section">
  <div class="container">
    <a href="<?= base_url('countries.php') ?>" class="back-link">
      ← <?= $lang==='fa' ? 'بازگشت به کشورها' : 'Back to Countries' ?>
    </a>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:28px;margin-bottom:48px" class="reveal">
      <div class="card" style="border-top:4px solid var(--blue)">
        <div class="card-icon" aria-hidden="true">📋</div>
        <h3><?= $lang==='fa' ? 'اطلاعات ویزا' : 'Visa Information' ?></h3>
        <p style="line-height:1.85"><?= nl2br(htmlspecialchars(t($country, 'visa_info'))) ?></p>
      </div>
      <div class="card" style="border-top:4px solid var(--red)">
        <div class="card-icon" aria-hidden="true">✅</div>
        <h3><?= $lang==='fa' ? 'الزامات' : 'Requirements' ?></h3>
        <p style="line-height:1.85">
          <?= nl2br(htmlspecialchars(t($country, 'requirements') ?: ($lang==='fa' ? 'اطلاعات بیشتر به زودی اضافه می‌شود.' : 'More information coming soon.'))) ?>
        </p>
      </div>
    </div>
    <div style="display:flex;gap:14px;flex-wrap:wrap">
      <a href="<?= base_url('contact.php') ?>" class="btn btn-danger">
        <?= $lang==='fa' ? 'درخواست مشاوره' : 'Request Consultation' ?>
      </a>
      <a href="<?= base_url('countries.php') ?>" class="btn btn-outline">
        <?= $lang==='fa' ? 'سایر کشورها' : 'Other Countries' ?>
      </a>
    </div>
  </div>
</section>
<?php if ($related): ?>
<section class="section section-light">
  <div class="container">
    <div class="section-header reveal">
      <h2><?= $lang==='fa' ? 'سایر مقاصد' : 'Other Destinations' ?></h2>
    </div>
    <div class="cards-grid">
      <?php foreach ($related as $r):
        $rf = $flags[$r['name_en']] ?? '🌍';
      ?>
      <article class="country-card reveal">
        <div class="country-card-banner" aria-hidden="true"><?= $rf ?></div>
        <div class="country-card-body">
          <h3><?= htmlspecialchars(t($r, 'name')) ?></h3>
          <p><?= htmlspecialchars(mb_substr(t($r, 'visa_info'), 0, 100)) ?>…</p>
          <a href="<?= base_url('countries.php?id=' . $r['id']) ?>" class="card-link" style="margin-top:12px">
            <?= $lang==='fa' ? 'جزئیات' : 'Details' ?> →
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php include 'includes/footer.php'; exit; }

// ---- LIST VIEW ----
$countries = $pdo->query("SELECT * FROM countries WHERE active=1 ORDER BY name_en")->fetchAll();
include 'includes/header.php';
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang==='fa' ? 'مقاصد' : 'Destinations' ?></div>
    <h1><?= $lang==='fa' ? 'کشورهای مقصد' : 'Destination Countries' ?></h1>
    <p><?= $lang==='fa' ? 'اطلاعات کامل ویزا و مهاجرت برای کشورهای مختلف' : 'Complete visa and immigration info for various countries' ?></p>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="cards-grid">
      <?php foreach ($countries as $i => $c):
        $flag = $flags[$c['name_en']] ?? '🌍';
      ?>
      <article class="country-card reveal delay-<?= ($i % 4) + 1 ?>">
        <div class="country-card-banner" aria-hidden="true"><?= $flag ?></div>
        <div class="country-card-body">
          <h3><?= htmlspecialchars(t($c, 'name')) ?></h3>
          <p><?= htmlspecialchars(mb_substr(t($c, 'visa_info'), 0, 110)) ?>…</p>
          <a href="<?= base_url('countries.php?id=' . $c['id']) ?>" class="card-link" style="margin-top:14px">
            <?= $lang==='fa' ? 'جزئیات' : 'Details' ?> →
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="cta-banner">
  <div class="container">
    <h2><?= $lang==='fa' ? 'کشور مقصد خود را انتخاب کردید؟' : 'Found Your Destination?' ?></h2>
    <p><?= $lang==='fa' ? 'با ما تماس بگیرید تا فرآیند را شروع کنیم' : 'Contact us to start the process' ?></p>
    <a href="<?= base_url('contact.php') ?>" class="btn btn-outline-chalk">
      <?= $lang==='fa' ? 'شروع کنید' : 'Get Started' ?>
    </a>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
