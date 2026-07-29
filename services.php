<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';

/* ── DETAIL VIEW ── */
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM services WHERE id=? AND active=1");
    $stmt->execute([intval($_GET['id'])]);
    $service = $stmt->fetch();
    if (!$service) { header('Location: ' . base_url('services.php')); exit; }

    // Related services
    $rel = $pdo->prepare("SELECT * FROM services WHERE active=1 AND id!=? ORDER BY sort_order LIMIT 3");
    $rel->execute([$service['id']]);
    $related = $rel->fetchAll();

    include 'includes/header.php';
?>

<section class="page-hero" style="position:relative;overflow:hidden">
  <!-- Passport + document decorations for service detail -->
  <div class="imm-float imm-passport"  style="position:absolute;top:18%;left:6%;opacity:.18" aria-hidden="true"></div>
  <div class="imm-float imm-stamp"     style="position:absolute;bottom:22%;right:7%;opacity:.15;font-size:.5rem" aria-hidden="true">APPROVED</div>
  <div class="imm-float imm-boarding"  style="position:absolute;top:30%;right:5%;opacity:.16" aria-hidden="true"></div>
  <div class="page-hero-inner">
    <div style="font-size:3.8rem;margin-bottom:16px;line-height:1" aria-hidden="true">
      <?= htmlspecialchars($service['icon'] ?? '📋') ?>
    </div>
    <h1><?= htmlspecialchars(t($service, 'title')) ?></h1>
    <p><?= htmlspecialchars(t($service, 'description')) ?></p>
  </div>
</section>

<section class="section">
  <div class="container-sm">
    <a href="<?= base_url('services') ?>" class="back-link">
      <?= $lang==='fa' ? '← بازگشت به خدمات' : '← Back to Services' ?>
    </a>

    <?php if ($service['image']): ?>
    <div style="margin-bottom:40px;border-radius:var(--radius-xl);overflow:hidden;max-height:420px" class="reveal">
      <img src="<?= base_url('uploads/' . htmlspecialchars($service['image'])) ?>"
           alt="<?= htmlspecialchars(t($service, 'title')) ?>"
           style="width:100%;height:420px;object-fit:cover;display:block"
           loading="lazy"
           data-parallax="0.1">
    </div>
    <?php endif; ?>

    <div class="detail-body reveal">
      <?= nl2br(htmlspecialchars(t($service, 'detail') ?: t($service, 'description'))) ?>
    </div>

    <!-- Service checklist visual -->
    <div style="background:var(--accent-blue);border-radius:var(--radius-lg);padding:32px;margin-top:40px" class="reveal">
      <h3 style="color:var(--navy);font-weight:800;margin-bottom:20px;font-size:1.1rem">
        <?= $lang==='fa' ? '✅ چه خدماتی شامل می‌شود؟' : '✅ What is included?' ?>
      </h3>
      <ul style="list-style:none;display:flex;flex-direction:column;gap:12px">
        <?php
        $includes = $lang==='fa'
          ? ['مشاوره اولیه رایگان','بررسی مدارک و مستندات','راهنمایی در تکمیل فرم‌ها','پیگیری پرونده','پشتیبانی پس از تایید']
          : ['Free initial consultation','Document review and verification','Form completion guidance','Case tracking','Post-approval support'];
        foreach ($includes as $item):
        ?>
        <li style="display:flex;align-items:center;gap:10px;color:var(--slate-dark);font-size:.9rem">
          <span style="width:18px;height:18px;background:var(--blue);border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.6rem;flex-shrink:0">✓</span>
          <?= htmlspecialchars($item) ?>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <div style="margin-top:40px;display:flex;gap:14px;flex-wrap:wrap" class="reveal">
      <a href="<?= base_url('contact.php') ?>" class="btn btn-danger">
        <?= $lang==='fa' ? 'درخواست مشاوره' : 'Request Consultation' ?>
      </a>
      <a href="<?= base_url('services.php') ?>" class="btn btn-outline">
        <?= $lang==='fa' ? 'سایر خدمات' : 'Other Services' ?>
      </a>
    </div>
  </div>
</section>

<?php if ($related): ?>
<section class="section section-light">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag blue"><?= $lang==='fa' ? 'خدمات مرتبط' : 'Related Services' ?></span>
      <h2><?= $lang==='fa' ? 'سایر خدمات ما' : 'Other Services' ?></h2>
    </div>
    <div class="cards-grid">
      <?php foreach ($related as $i => $s): ?>
      <article class="card reveal delay-<?= $i + 1 ?>">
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
<?php endif; ?>

<section class="cta-banner">
  <div class="container">
    <h2><?= $lang==='fa' ? 'آماده شروع هستید؟' : 'Ready to Get Started?' ?></h2>
    <p><?= $lang==='fa' ? 'همین امروز با ما تماس بگیرید' : 'Contact us today for a free consultation' ?></p>
    <a href="<?= base_url('contact.php') ?>" class="btn btn-outline-chalk">
      <?= $lang==='fa' ? 'تماس با ما' : 'Contact Us' ?>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; exit; }

/* ── LIST VIEW ── */
$services = $pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort_order")->fetchAll();
include 'includes/header.php';
?>

<section class="page-hero" style="position:relative;overflow:hidden">
  <!-- Document/passport objects for services page -->
  <div class="imm-float imm-passport"  style="position:absolute;top:20%;left:5%;opacity:.2"  aria-hidden="true"></div>
  <div class="imm-float imm-stamp"     style="position:absolute;top:25%;right:6%;opacity:.18;font-size:.5rem" aria-hidden="true">VISA</div>
  <div class="imm-float imm-suitcase"  style="position:absolute;bottom:20%;left:12%;opacity:.15" aria-hidden="true"></div>
  <!-- Route dots SVG -->
  <svg style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none;opacity:.06" viewBox="0 0 1440 400" aria-hidden="true">
    <path d="M0,320 Q360,120 720,200 Q1080,280 1440,80"
          fill="none" stroke="white" stroke-width="1.5" stroke-dasharray="10,8"/>
    <circle cx="360"  cy="200" r="3" fill="white" opacity=".5"/>
    <circle cx="720"  cy="200" r="3" fill="white" opacity=".5"/>
    <circle cx="1080" cy="200" r="3" fill="white" opacity=".5"/>
  </svg>
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang==='fa' ? 'خدمات ما' : 'Our Services' ?></div>
    <h1><?= $lang==='fa' ? 'راه‌حل‌های جامع مهاجرتی' : 'Comprehensive Immigration Solutions' ?></h1>
    <p><?= $lang==='fa' ? 'هر آنچه برای مهاجرت موفق نیاز دارید' : 'Everything you need for a successful immigration journey' ?></p>
  </div>
</section>

<section class="section" style="position:relative;overflow:hidden">
  <!-- Subtle background grid -->
  <div class="deco-grid" aria-hidden="true"></div>

  <div class="container" style="position:relative;z-index:2">
    <?php if (empty($services)): ?>
    <div style="text-align:center;padding:80px 20px">
      <div style="font-size:4rem;margin-bottom:16px">📋</div>
      <p style="color:var(--slate-dark)"><?= $lang==='fa' ? 'هنوز خدماتی اضافه نشده.' : 'No services added yet.' ?></p>
    </div>
    <?php else: ?>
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
    <?php endif; ?>
  </div>
</section>

<section class="cta-banner">
  <div class="container">
    <h2><?= $lang==='fa' ? 'سوالی دارید؟' : 'Have a Question?' ?></h2>
    <p><?= $lang==='fa' ? 'تیم ما آماده پاسخگویی به تمام سوالات شماست' : 'Our team is ready to answer all your questions' ?></p>
    <a href="<?= base_url('contact.php') ?>" class="btn btn-outline-chalk">
      <?= $lang==='fa' ? 'تماس با ما' : 'Contact Us' ?>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
