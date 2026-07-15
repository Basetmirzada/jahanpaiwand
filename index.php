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
<section class="hero" aria-label="<?= $lang==='fa'?'بخش اصلی':'Hero section' ?>">
  <div class="hero-bg-map" aria-hidden="true"></div>
  <div class="hero-glow"     aria-hidden="true"></div>
  <div class="hero-particles"aria-hidden="true"></div>

  <!-- Decorative immigration objects -->
  <div class="deco-globe-lines" style="top:15%;right:8%;opacity:.05" aria-hidden="true"></div>
  <div class="deco-passport"    style="top:20%;left:6%;animation-delay:2s" aria-hidden="true"></div>
  <div class="deco-pin"         style="top:38%;left:22%" aria-hidden="true"></div>
  <div class="deco-pin"         style="top:55%;right:18%;animation-delay:1.5s" aria-hidden="true"></div>

  <!-- Animated airplane track -->
  <div class="airplane-track" aria-hidden="true">
    <div class="airplane-path"></div>
    <div class="airplane">✈</div>
  </div>

  <!-- SVG flight path decoration -->
  <svg class="deco-path" viewBox="0 0 1440 600" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <path d="M0,300 Q360,100 720,300 Q1080,500 1440,300"
          fill="none" stroke="rgba(5,48,140,0.6)" stroke-width="1.5"
          stroke-dasharray="12,6"/>
  </svg>

  <!-- Hero Content -->
  <div class="hero-content">
    <div class="hero-eyebrow">
      <?= $lang==='fa' ? 'مشاوره مهاجرتی حرفه‌ای' : 'Professional Immigration Consulting' ?>
    </div>
    <h1>
      <?php if ($lang==='fa'): ?>
        سفر شما به <span class="highlight">آینده‌ای بهتر</span> اینجا شروع می‌شود
      <?php else: ?>
        Your Journey to a <span class="highlight">Better Future</span> Starts Here
      <?php endif; ?>
    </h1>
    <p><?= htmlspecialchars(setting('hero_subtitle')) ?></p>
    <div class="hero-btns">
      <a href="<?= base_url('contact.php') ?>" class="btn btn-danger">
        <?= $lang==='fa' ? 'مشاوره رایگان' : 'Free Consultation' ?>
      </a>
      <a href="<?= base_url('services.php') ?>" class="btn btn-outline-chalk">
        <?= $lang==='fa' ? 'خدمات ما' : 'Our Services' ?>
      </a>
    </div>
    <!-- Animated stat counters -->
    <div class="hero-stats" role="list">
      <div class="stat" role="listitem">
        <div class="stat-num" data-target="500" data-suffix="+" aria-label="500+ happy clients">0</div>
        <div class="stat-label"><?= $lang==='fa' ? 'مشتری موفق' : 'Happy Clients' ?></div>
      </div>
      <div class="stat" role="listitem">
        <div class="stat-num" data-target="15" data-suffix="+" aria-label="15+ years experience">0</div>
        <div class="stat-label"><?= $lang==='fa' ? 'سال تجربه' : 'Years Experience' ?></div>
      </div>
      <div class="stat" role="listitem">
        <div class="stat-num" data-target="20" data-suffix="+" aria-label="20+ countries">0</div>
        <div class="stat-label"><?= $lang==='fa' ? 'کشور' : 'Countries' ?></div>
      </div>
      <div class="stat" role="listitem">
        <div class="stat-num" data-target="98" data-suffix="%" aria-label="98% success rate">0</div>
        <div class="stat-label"><?= $lang==='fa' ? 'نرخ موفقیت' : 'Success Rate' ?></div>
      </div>
    </div>
  </div>
</section>

<!-- ===== SERVICES ===== -->
<section class="section" id="services">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag"><?= $lang==='fa' ? 'خدمات ما' : 'Our Services' ?></span>
      <h2><?= $lang==='fa' ? 'چه کمکی می‌توانیم بکنیم؟' : 'How Can We Help You?' ?></h2>
      <p><?= $lang==='fa' ? 'طیف کاملی از خدمات مهاجرتی برای هر نیاز شما' : 'A full range of immigration services for every need' ?></p>
    </div>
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
    <div class="text-center mt-12 reveal">
      <a href="<?= base_url('services.php') ?>" class="btn btn-outline">
        <?= $lang==='fa' ? 'همه خدمات' : 'All Services' ?>
      </a>
    </div>
  </div>
</section>

<!-- ===== COUNTRIES ===== -->
<section class="section section-light">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag blue"><?= $lang==='fa' ? 'مقاصد' : 'Destinations' ?></span>
      <h2><?= $lang==='fa' ? 'کشورهای مقصد' : 'Destination Countries' ?></h2>
      <p><?= $lang==='fa' ? 'اطلاعات ویزا و مهاجرت برای کشورهای برتر' : 'Visa and immigration info for top destinations' ?></p>
    </div>
    <?php
    $flags = ['Austria'=>'🇦🇹','Germany'=>'🇩🇪','Turkey'=>'🇹🇷','Iran'=>'🇮🇷'];
    ?>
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

<!-- ===== LATEST NEWS ===== -->
<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag"><?= $lang==='fa' ? 'اخبار' : 'News' ?></span>
      <h2><?= $lang==='fa' ? 'آخرین اخبار و مقالات' : 'Latest News & Articles' ?></h2>
    </div>
    <div class="cards-grid">
      <?php foreach ($latestNews as $i => $n): ?>
      <article class="news-card reveal delay-<?= ($i % 3) + 1 ?>">
        <div class="news-card-img">
          <?php if ($n['image']): ?>
          <img src="<?= base_url('uploads/' . htmlspecialchars($n['image'])) ?>"
               alt="<?= htmlspecialchars(t($n, 'title')) ?>" loading="lazy">
          <?php else: ?>
          <div class="placeholder" aria-hidden="true">📰</div>
          <?php endif; ?>
        </div>
        <div class="news-card-body">
          <div class="news-meta">
            <span class="news-cat"><?= htmlspecialchars($n['category'] ?: 'news') ?></span>
            <span><?= date('M d, Y', strtotime($n['created_at'])) ?></span>
          </div>
          <h3><?= htmlspecialchars(t($n, 'title')) ?></h3>
          <p><?= htmlspecialchars(mb_substr(t($n, 'summary'), 0, 110)) ?>…</p>
          <a href="<?= base_url('news.php?id=' . $n['id']) ?>" class="card-link" style="margin-top:14px">
            <?= $lang==='fa' ? 'ادامه مطلب' : 'Read More' ?> →
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-12 reveal">
      <a href="<?= base_url('news.php') ?>" class="btn btn-outline">
        <?= $lang==='fa' ? 'همه اخبار' : 'All Articles' ?>
      </a>
    </div>
  </div>
</section>

<!-- ===== WHY JAHANPAIWAND ===== -->
<section class="section section-dark">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag"><?= $lang==='fa' ? 'چرا جهان پیوند' : 'Why JahanPaiwand' ?></span>
      <h2><?= $lang==='fa' ? 'چرا ما را انتخاب کنید؟' : 'Why Choose Us?' ?></h2>
      <p><?= $lang==='fa' ? 'ما بیش از یک آژانس مهاجرتی هستیم' : 'We are more than just an immigration agency' ?></p>
    </div>
    <div class="trust-grid">
      <div class="trust-item reveal">
        <span class="trust-icon">🏆</span>
        <h4><?= $lang==='fa' ? 'تجربه اثبات‌شده' : 'Proven Experience' ?></h4>
        <p><?= $lang==='fa' ? 'بیش از ۱۵ سال در صنعت مهاجرت' : 'Over 15 years in the immigration industry' ?></p>
      </div>
      <div class="trust-item reveal delay-1">
        <span class="trust-icon">🔒</span>
        <h4><?= $lang==='fa' ? 'امن و مطمئن' : 'Safe & Reliable' ?></h4>
        <p><?= $lang==='fa' ? 'اطلاعات شما کاملاً محرمانه است' : 'Your information is completely confidential' ?></p>
      </div>
      <div class="trust-item reveal delay-2">
        <span class="trust-icon">🌍</span>
        <h4><?= $lang==='fa' ? 'شبکه جهانی' : 'Global Network' ?></h4>
        <p><?= $lang==='fa' ? 'شرکا در بیش از ۲۰ کشور' : 'Partners in over 20 countries' ?></p>
      </div>
      <div class="trust-item reveal delay-3">
        <span class="trust-icon">💬</span>
        <h4><?= $lang==='fa' ? 'پشتیبانی ۲۴/۷' : '24/7 Support' ?></h4>
        <p><?= $lang==='fa' ? 'همیشه در کنار شما هستیم' : 'We are always here for you' ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section class="cta-banner">
  <div class="container">
    <h2><?= $lang==='fa' ? 'آماده شروع سفر خود هستید؟' : 'Ready to Start Your Journey?' ?></h2>
    <p><?= $lang==='fa' ? 'همین امروز با ما تماس بگیرید و مشاوره رایگان دریافت کنید' : 'Contact us today and get a free consultation' ?></p>
    <a href="<?= base_url('contact.php') ?>" class="btn btn-outline-chalk">
      <?= $lang==='fa' ? 'تماس با ما' : 'Contact Us Now' ?>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
