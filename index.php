<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';

$services   = $pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort_order LIMIT 6")->fetchAll();
$countries  = $pdo->query("SELECT * FROM countries WHERE active=1 LIMIT 4")->fetchAll();
$latestNews = $pdo->query("SELECT * FROM news WHERE active=1 ORDER BY created_at DESC LIMIT 3")->fetchAll();
include 'includes/header.php';
?>

<!-- ===== HERO ===== -->
<section class="hero">
  <div class="hero-bg-map"></div>
  <div class="hero-glow"></div>
  <div class="airplane-track">
    <div class="airplane-path"></div>
    <div class="airplane">✈</div>
  </div>
  <div class="hero-content fade-in">
    <div class="hero-eyebrow"><?= $lang==='fa'?'مشاوره مهاجرتی حرفه‌ای':'Professional Immigration Consulting' ?></div>
    <h1>
      <?= $lang==='fa'
        ? 'سفر شما به <span class="highlight">آینده‌ای بهتر</span> اینجا شروع می‌شود'
        : 'Your Journey to a <span class="highlight">Better Future</span> Starts Here'
      ?>
    </h1>
    <p><?= htmlspecialchars(setting('hero_subtitle')) ?></p>
    <div class="hero-btns">
      <a href="<?= base_url('contact.php') ?>" class="btn btn-flare"><?= $lang==='fa'?'مشاوره رایگان':'Free Consultation' ?></a>
      <a href="<?= base_url('services.php') ?>" class="btn btn-outline-chalk"><?= $lang==='fa'?'خدمات ما':'Our Services' ?></a>
    </div>
    <div class="hero-stats">
      <div class="stat"><div class="stat-num" data-target="500" data-suffix="+">0</div><div class="stat-label"><?= $lang==='fa'?'مشتری موفق':'Happy Clients' ?></div></div>
      <div class="stat"><div class="stat-num" data-target="15" data-suffix="+">0</div><div class="stat-label"><?= $lang==='fa'?'سال تجربه':'Years Experience' ?></div></div>
      <div class="stat"><div class="stat-num" data-target="20" data-suffix="+">0</div><div class="stat-label"><?= $lang==='fa'?'کشور':'Countries' ?></div></div>
      <div class="stat"><div class="stat-num" data-target="98" data-suffix="%">0</div><div class="stat-label"><?= $lang==='fa'?'نرخ موفقیت':'Success Rate' ?></div></div>
    </div>
  </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="section">
  <div class="container">
    <div class="section-header fade-in">
      <span class="section-tag"><?= $lang==='fa'?'خدمات ما':'Our Services' ?></span>
      <h2><?= $lang==='fa'?'چه کمکی می‌توانیم بکنیم؟':'How Can We Help You?' ?></h2>
      <p><?= $lang==='fa'?'طیف کاملی از خدمات مهاجرتی برای هر نیاز شما':'A full range of immigration services for every need' ?></p>
    </div>
    <div class="cards-grid">
      <?php foreach ($services as $i => $s): ?>
      <div class="card fade-in fade-in-delay-<?= ($i%3)+1 ?>">
        <div class="card-icon"><?= htmlspecialchars($s['icon'] ?? '📋') ?></div>
        <h3><?= htmlspecialchars(t($s,'title')) ?></h3>
        <p><?= htmlspecialchars(t($s,'description')) ?></p>
        <a href="<?= base_url('services.php?id='.$s['id']) ?>" class="card-link"><?= $lang==='fa'?'بیشتر بخوانید':'Read More' ?> →</a>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:48px" class="fade-in">
      <a href="<?= base_url('services.php') ?>" class="btn btn-outline-royal"><?= $lang==='fa'?'همه خدمات':'All Services' ?></a>
    </div>
  </div>
</section>

<!-- ===== COUNTRIES ===== -->
<section class="section section-chalk">
  <div class="container">
    <div class="section-header fade-in">
      <span class="section-tag royal"><?= $lang==='fa'?'مقاصد':'Destinations' ?></span>
      <h2><?= $lang==='fa'?'کشورهای مقصد':'Destination Countries' ?></h2>
      <p><?= $lang==='fa'?'اطلاعات ویزا و مهاجرت برای کشورهای برتر':'Visa and immigration info for top destinations' ?></p>
    </div>
    <div class="cards-grid">
      <?php
      $flags = ['Austria'=>'🇦🇹','Germany'=>'🇩🇪','Turkey'=>'🇹🇷','Iran'=>'🇮🇷'];
      foreach ($countries as $i => $c):
        $flag = $flags[$c['name_en']] ?? '🌍';
      ?>
      <div class="country-card fade-in fade-in-delay-<?= ($i%4)+1 ?>">
        <div class="country-card-banner"><?= $flag ?></div>
        <div class="country-card-body">
          <h3><?= htmlspecialchars(t($c,'name')) ?></h3>
          <p><?= htmlspecialchars(mb_substr(t($c,'visa_info'),0,110)) ?>...</p>
          <a href="<?= base_url('countries.php?id='.$c['id']) ?>" class="card-link" style="margin-top:14px"><?= $lang==='fa'?'جزئیات':'Details' ?> →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ===== LATEST NEWS ===== -->
<section class="section">
  <div class="container">
    <div class="section-header fade-in">
      <span class="section-tag"><?= $lang==='fa'?'اخبار':'News' ?></span>
      <h2><?= $lang==='fa'?'آخرین اخبار و مقالات':'Latest News & Articles' ?></h2>
    </div>
    <div class="cards-grid">
      <?php foreach ($latestNews as $i => $n): ?>
      <div class="news-card fade-in fade-in-delay-<?= ($i%3)+1 ?>">
        <div class="news-card-img">
          <?php if ($n['image']): ?>
          <img src="<?= base_url('uploads/'.htmlspecialchars($n['image'])) ?>" alt="">
          <?php else: ?>
          <div class="placeholder">📰</div>
          <?php endif; ?>
        </div>
        <div class="news-card-body">
          <div class="news-meta">
            <span class="news-cat"><?= htmlspecialchars($n['category'] ?: 'news') ?></span>
            <span><?= date('M d, Y', strtotime($n['created_at'])) ?></span>
          </div>
          <h3><?= htmlspecialchars(t($n,'title')) ?></h3>
          <p><?= htmlspecialchars(mb_substr(t($n,'summary'),0,110)) ?>...</p>
          <a href="<?= base_url('news.php?id='.$n['id']) ?>" class="card-link" style="margin-top:14px"><?= $lang==='fa'?'ادامه مطلب':'Read More' ?> →</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:48px" class="fade-in">
      <a href="<?= base_url('news.php') ?>" class="btn btn-outline-royal"><?= $lang==='fa'?'همه اخبار':'All Articles' ?></a>
    </div>
  </div>
</section>

<!-- ===== WHY RAHAM ===== -->
<section class="section section-midnight">
  <div class="container">
    <div class="section-header fade-in">
      <span class="section-tag"><?= $lang==='fa'?'چرا رهام':'Why Raham' ?></span>
      <h2><?= $lang==='fa'?'چرا ما را انتخاب کنید؟':'Why Choose Us?' ?></h2>
      <p><?= $lang==='fa'?'ما بیش از یک آژانس مهاجرتی هستیم':'We are more than just an immigration agency' ?></p>
    </div>
    <div class="trust-grid">
      <div class="trust-item fade-in"><div class="trust-icon">🏆</div><h4><?= $lang==='fa'?'تجربه اثبات‌شده':'Proven Experience' ?></h4><p><?= $lang==='fa'?'بیش از ۱۵ سال در صنعت مهاجرت':'Over 15 years in the immigration industry' ?></p></div>
      <div class="trust-item fade-in fade-in-delay-1"><div class="trust-icon">🔒</div><h4><?= $lang==='fa'?'امن و مطمئن':'Safe & Reliable' ?></h4><p><?= $lang==='fa'?'اطلاعات شما کاملاً محرمانه است':'Your information is completely confidential' ?></p></div>
      <div class="trust-item fade-in fade-in-delay-2"><div class="trust-icon">🌍</div><h4><?= $lang==='fa'?'شبکه جهانی':'Global Network' ?></h4><p><?= $lang==='fa'?'شرکا در بیش از ۲۰ کشور':'Partners in over 20 countries' ?></p></div>
      <div class="trust-item fade-in fade-in-delay-3"><div class="trust-icon">💬</div><h4><?= $lang==='fa'?'پشتیبانی ۲۴/۷':'24/7 Support' ?></h4><p><?= $lang==='fa'?'همیشه در کنار شما هستیم':'We are always here for you' ?></p></div>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section class="cta-banner fade-in">
  <div class="container">
    <h2><?= $lang==='fa'?'آماده شروع سفر خود هستید؟':'Ready to Start Your Journey?' ?></h2>
    <p><?= $lang==='fa'?'همین امروز با ما تماس بگیرید و مشاوره رایگان دریافت کنید':'Contact us today and get a free consultation' ?></p>
    <a href="<?= base_url('contact.php') ?>" class="btn btn-outline-chalk"><?= $lang==='fa'?'تماس با ما':'Contact Us Now' ?></a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
