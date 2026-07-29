<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';

// Extend flag map — fallback to globe for unknown countries
$flags = [
    'Austria'=>'🇦🇹','Germany'=>'🇩🇪','Turkey'=>'🇹🇷','Iran'=>'🇮🇷',
    'Canada'=>'🇨🇦','France'=>'🇫🇷','Italy'=>'🇮🇹','Spain'=>'🇪🇸',
    'UK'=>'🇬🇧','UAE'=>'🇦🇪','USA'=>'🇺🇸','Australia'=>'🇦🇺',
];

/* ── DETAIL VIEW ── */
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM countries WHERE id=? AND active=1");
    $stmt->execute([intval($_GET['id'])]);
    $country = $stmt->fetch();
    if (!$country) { header('Location: ' . base_url('countries.php')); exit; }

    $flag = $flags[$country['name_en']] ?? '🌍';
    $related = $pdo->prepare("SELECT * FROM countries WHERE active=1 AND id!=? ORDER BY name_en LIMIT 3");
    $related->execute([$country['id']]);
    $related = $related->fetchAll();

    include 'includes/header.php';
?>

<section class="page-hero" style="position:relative;overflow:hidden">
  <!-- Globe + pin decorations -->
  <div class="imm-float imm-globe"  style="position:absolute;top:8%;right:5%;opacity:.2;width:90px;height:90px"  aria-hidden="true"></div>
  <div class="imm-float imm-pin"    style="position:absolute;bottom:28%;left:8%;opacity:.5"  aria-hidden="true"></div>
  <div class="imm-float imm-pin"    style="position:absolute;top:35%;right:20%;opacity:.45" aria-hidden="true"></div>
  <!-- Route SVG -->
  <svg style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none;opacity:.07" viewBox="0 0 1440 400" aria-hidden="true">
    <path d="M200,350 Q500,100 800,200 Q1100,300 1300,80"
          fill="none" stroke="white" stroke-width="1.5" stroke-dasharray="12,8"/>
  </svg>
  <div class="page-hero-inner">
    <div style="font-size:5.5rem;margin-bottom:12px;line-height:1" aria-hidden="true"><?= $flag ?></div>
    <h1><?= htmlspecialchars(t($country, 'name')) ?></h1>
    <p><?= $lang==='fa' ? 'اطلاعات کامل ویزا و مهاجرت' : 'Complete visa and immigration information' ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <a href="<?= base_url('countries.php') ?>" class="back-link">
      <?= $lang==='fa' ? '← بازگشت به کشورها' : '← Back to Countries' ?>
    </a>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:28px;margin:32px 0 48px" class="reveal">
      <!-- Visa Information card -->
      <div class="card" style="border-top:4px solid var(--blue)">
        <div class="card-icon" aria-hidden="true">📋</div>
        <h3><?= $lang==='fa' ? 'اطلاعات ویزا' : 'Visa Information' ?></h3>
        <div class="detail-body" style="margin-top:10px">
          <?= nl2br(htmlspecialchars(t($country, 'visa_info'))) ?>
        </div>
      </div>
      <!-- Requirements card -->
      <div class="card" style="border-top:4px solid var(--red)">
        <div class="card-icon" aria-hidden="true">✅</div>
        <h3><?= $lang==='fa' ? 'الزامات و شرایط' : 'Requirements' ?></h3>
        <div class="detail-body" style="margin-top:10px">
          <?php
          $req = t($country, 'requirements');
          echo $req
            ? nl2br(htmlspecialchars($req))
            : '<p style="color:var(--slate)">' . ($lang==='fa' ? 'اطلاعات بیشتر به زودی اضافه می‌شود.' : 'More information coming soon.') . '</p>';
          ?>
        </div>
      </div>
    </div>

    <!-- Process timeline for this country -->
    <div style="background:var(--bg-alt);border-radius:var(--radius-xl);padding:40px;margin-bottom:40px" class="reveal">
      <h3 style="font-size:1.15rem;font-weight:800;color:var(--navy);margin-bottom:28px">
        <?= $lang==='fa' ? '🗺️ مراحل مهاجرت به ' . htmlspecialchars(t($country,'name')) : '🗺️ Immigration Steps to ' . htmlspecialchars(t($country,'name')) ?>
      </h3>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:20px">
        <?php
        $steps = $lang==='fa'
          ? ['📝 مشاوره اولیه','📂 جمع‌آوری مدارک','🖊️ تکمیل فرم‌ها','📬 ارسال درخواست','✈️ سفر به مقصد']
          : ['📝 Initial Consultation','📂 Document Collection','🖊️ Form Completion','📬 Application Submission','✈️ Travel to Destination'];
        foreach ($steps as $i => $step):
        ?>
        <div style="text-align:center;padding:20px 12px;background:var(--white);border-radius:var(--radius-lg);box-shadow:var(--shadow-xs)">
          <div style="font-size:1.6rem;margin-bottom:8px;line-height:1"><?= mb_substr($step,0,2) ?></div>
          <div style="font-size:.78rem;font-weight:600;color:var(--navy)"><?= htmlspecialchars(mb_substr($step,3)) ?></div>
          <div style="width:24px;height:2px;background:var(--blue);border-radius:2px;margin:10px auto 0"></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div style="display:flex;gap:14px;flex-wrap:wrap" class="reveal">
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
      <span class="section-tag blue"><?= $lang==='fa' ? 'سایر مقاصد' : 'Other Destinations' ?></span>
      <h2><?= $lang==='fa' ? 'کشورهای دیگر' : 'Other Countries' ?></h2>
    </div>
    <div class="cards-grid">
      <?php foreach ($related as $i => $r):
        $rf = $flags[$r['name_en']] ?? '🌍';
      ?>
      <article class="country-card reveal delay-<?= $i + 1 ?>">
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

<section class="cta-banner cta-blue">
  <div class="container">
    <h2><?= $lang==='fa' ? 'آماده مهاجرت به ' . htmlspecialchars(t($country,'name')) . ' هستید؟' : 'Ready to Immigrate to ' . htmlspecialchars(t($country,'name')) . '?' ?></h2>
    <p><?= $lang==='fa' ? 'با تیم ما تماس بگیرید' : 'Get in touch with our team' ?></p>
    <a href="<?= base_url('contact.php') ?>" class="btn btn-white">
      <?= $lang==='fa' ? 'شروع کنید' : 'Get Started' ?>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; exit; }

/* ── LIST VIEW ── */
$countries = $pdo->query("SELECT * FROM countries WHERE active=1 ORDER BY name_en")->fetchAll();
include 'includes/header.php';
?>

<section class="page-hero" style="position:relative;overflow:hidden">
  <!-- Globe + multiple pins for countries page -->
  <div class="imm-float imm-globe"  style="position:absolute;top:10%;right:4%;opacity:.2;width:110px;height:110px" aria-hidden="true"></div>
  <div class="imm-float imm-globe"  style="position:absolute;bottom:10%;left:3%;opacity:.1;width:70px;height:70px"  aria-hidden="true"></div>
  <div class="imm-float imm-pin"    style="position:absolute;top:28%;left:15%;opacity:.5"  aria-hidden="true"></div>
  <div class="imm-float imm-pin"    style="position:absolute;top:45%;right:16%;opacity:.4" aria-hidden="true"></div>
  <div class="imm-float imm-pin"    style="position:absolute;bottom:30%;left:40%;opacity:.45" aria-hidden="true"></div>
  <!-- World route lines -->
  <svg style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none;opacity:.07" viewBox="0 0 1440 400" aria-hidden="true">
    <path d="M100,320 Q400,80 720,180 Q1040,280 1340,100"
          fill="none" stroke="white" stroke-width="1.5" stroke-dasharray="10,8"/>
    <path d="M0,200 Q360,320 720,200 Q1080,80 1440,200"
          fill="none" stroke="white" stroke-width="1" stroke-dasharray="6,10" opacity=".5"/>
  </svg>
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang==='fa' ? 'مقاصد' : 'Destinations' ?></div>
    <h1><?= $lang==='fa' ? 'کشورهای مقصد' : 'Destination Countries' ?></h1>
    <p><?= $lang==='fa' ? 'اطلاعات کامل ویزا و مهاجرت برای کشورهای مختلف' : 'Complete visa and immigration info for countries worldwide' ?></p>
  </div>
</section>

<section class="section" style="position:relative;overflow:hidden">
  <!-- Subtle route SVG in background -->
  <svg class="deco-path" viewBox="0 0 1440 600" aria-hidden="true">
    <path d="M 0,400 Q 360,200 720,300 Q 1080,400 1440,200"
          fill="none" stroke="rgba(5,48,140,1)" stroke-width="2"/>
  </svg>

  <div class="container" style="position:relative;z-index:2">
    <?php if (empty($countries)): ?>
    <div style="text-align:center;padding:80px 20px">
      <div style="font-size:4rem;margin-bottom:16px" aria-hidden="true">🌍</div>
      <p style="color:var(--slate-dark)"><?= $lang==='fa' ? 'هنوز کشوری اضافه نشده.' : 'No countries added yet.' ?></p>
    </div>
    <?php else: ?>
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
    <?php endif; ?>
  </div>
</section>

<section class="cta-banner">
  <div class="container">
    <h2><?= $lang==='fa' ? 'کشور مقصد خود را انتخاب کردید؟' : 'Found Your Destination?' ?></h2>
    <p><?= $lang==='fa' ? 'با ما تماس بگیرید تا فرآیند مهاجرت را شروع کنیم' : 'Contact us to start your immigration process' ?></p>
    <a href="<?= base_url('contact.php') ?>" class="btn btn-outline-chalk">
      <?= $lang==='fa' ? 'شروع کنید' : 'Get Started' ?>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
