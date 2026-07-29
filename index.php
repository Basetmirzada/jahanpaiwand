<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';

$services   = $pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort_order LIMIT 6")->fetchAll();
$countries  = $pdo->query("SELECT * FROM countries WHERE active=1 LIMIT 4")->fetchAll();
$latestNews = $pdo->query("SELECT * FROM news WHERE active=1 ORDER BY created_at DESC LIMIT 3")->fetchAll();

$heroBg    = setting('hero_bg')    ? base_url('uploads/' . setting('hero_bg'))    : '';
$heroImage = setting('hero_image') ? base_url('uploads/' . setting('hero_image')) : '';

include 'includes/header.php';
?>

<!-- ═══════════════════════════════════════════════════════
     HERO — International Journey Begins
═══════════════════════════════════════════════════════ -->
<section class="hero" aria-label="<?= $lang==='fa'?'بخش اصلی':'Hero section' ?>">

  <!-- Dynamic background image -->
  <?php if ($heroBg): ?>
  <div class="hero-bg-img" style="background-image:url('<?= htmlspecialchars($heroBg) ?>')" aria-hidden="true"></div>
  <?php endif; ?>

  <div class="hero-bg-map"      aria-hidden="true"></div>
  <div class="hero-glow"        aria-hidden="true"></div>
  <div class="hero-particles"   aria-hidden="true"></div>

  <!-- Location pins -->
  <div class="imm-float imm-pin" style="top:28%;left:18%"  aria-hidden="true"></div>
  <div class="imm-float imm-pin" style="top:42%;right:22%" aria-hidden="true"></div>
  <div class="imm-float imm-pin" style="top:65%;left:38%"  aria-hidden="true"></div>

  <!-- Passport object -->
  <div class="imm-float imm-passport" style="top:20%;left:6%;opacity:.4" aria-hidden="true"></div>

  <!-- Globe wireframe -->
  <div class="imm-float imm-globe"    style="top:10%;right:8%;opacity:.2" aria-hidden="true"></div>

  <!-- Boarding pass -->
  <div class="imm-float imm-boarding" style="bottom:28%;right:7%;opacity:.35" aria-hidden="true"></div>

  <!-- ═══ SVG AIRPLANE ANIMATION SYSTEM ═══ -->
  <div class="airplane-svg-wrap" aria-hidden="true" role="presentation">
    <svg viewBox="0 0 1440 600" preserveAspectRatio="xMidYMid slice"
         xmlns="http://www.w3.org/2000/svg">
      <!-- Dotted flight path (static decoration) -->
      <path id="flightPathBg"
            d="M -80,480 C 200,380 360,200 580,240 C 800,280 900,160 1060,140 C 1220,120 1340,180 1520,120"
            fill="none" stroke="rgba(255,255,255,0.08)" stroke-width="1.5"
            stroke-dasharray="10,7"/>

      <!-- Animated glow trail -->
      <path id="flightTrail"
            d="M -80,480 C 200,380 360,200 580,240 C 800,280 900,160 1060,140 C 1220,120 1340,180 1520,120"
            class="flight-trail"
            style="--trail-len:1200"/>

      <!-- The flight path the airplane follows (invisible — used by JS) -->
      <path id="flightPathLine"
            d="M -80,480 C 200,380 360,200 580,240 C 800,280 900,160 1060,140 C 1220,120 1340,180 1520,120"
            fill="none" stroke="transparent" stroke-width="1"/>

      <!-- Destination markers -->
      <circle class="flight-dot" cx="580" cy="240" r="4"><title>Vienna</title></circle>
      <circle class="flight-dot" cx="1060" cy="140" r="4" style="animation-delay:.6s"><title>Berlin</title></circle>
      <circle class="flight-dot" cx="1340" cy="180" r="4" style="animation-delay:1.2s"><title>Istanbul</title></circle>

      <!-- Destination labels -->
      <text class="flight-dot-label" x="588" y="232">Vienna</text>
      <text class="flight-dot-label" x="1068" y="132">Berlin</text>
      <text class="flight-dot-label" x="1270" y="172">Istanbul</text>

      <!-- ✈ SVG Airplane — minimal vector -->
      <g id="svgAirplane" transform="translate(0,0)">
        <!-- Fuselage -->
        <path d="M40,14 L8,20 L2,14 L8,8 Z"
              fill="#ffffff" opacity=".95"
              filter="url(#planeGlow)"/>
        <!-- Wing -->
        <path d="M22,14 L30,4 L35,6 L28,14 L35,22 L30,24 Z"
              fill="#ffffff" opacity=".85"/>
        <!-- Tail fin -->
        <path d="M6,14 L10,9 L12,10 L10,14 L12,18 L10,19 Z"
              fill="#ffffff" opacity=".7"/>
        <!-- Engine highlight -->
        <circle cx="22" cy="14" r="2.5" fill="rgba(5,48,140,0.9)" opacity=".9"/>
        <!-- Window glow -->
        <circle cx="28" cy="14" r="1.2" fill="rgba(255,220,80,0.8)"/>
        <circle cx="32" cy="14" r="1"   fill="rgba(255,220,80,0.6)"/>
      </g>

      <!-- Glow filter for airplane -->
      <defs>
        <filter id="planeGlow" x="-40%" y="-40%" width="180%" height="180%">
          <feGaussianBlur stdDeviation="3" result="blur"/>
          <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
        </filter>
      </defs>
    </svg>
  </div>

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
      <a href="<?= base_url('contact') ?>" class="btn btn-danger">
        <?= $lang==='fa' ? 'مشاوره رایگان' : 'Free Consultation' ?>
      </a>
      <a href="<?= base_url('services') ?>" class="btn btn-outline-chalk">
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
        <div class="stat-num" data-target="15" data-suffix="+" aria-label="15+ years">0</div>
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

<!-- ═══════════════════════════════════════════════════════
     SCROLL STORYTELLING STRIP
═══════════════════════════════════════════════════════ -->
<section class="section section-light story-section" aria-label="<?= $lang==='fa'?'مراحل سفر مهاجرتی':'Immigration journey steps' ?>">
  <div class="container">

    <div class="section-header reveal">
      <span class="section-tag"><?= $lang==='fa' ? 'سفر شما' : 'Your Journey' ?></span>
      <h2><?= $lang==='fa' ? 'از ایده تا مقصد' : 'From Idea to Destination' ?></h2>
      <p><?= $lang==='fa' ? 'هر مهاجرت یک داستان است. ما در کنار شما آن را می‌نویسیم.' : 'Every immigration is a story. We help you write it.' ?></p>
    </div>

    <div class="story-timeline">
      <div class="story-progress-track" aria-hidden="true">
        <div class="story-progress-line-fill"></div>
      </div>

      <!-- Step 1: Begin the journey -->
      <div class="story-step">
        <div class="story-step-dot" aria-hidden="true"></div>
        <span class="story-step-tag"><?= $lang==='fa' ? 'گام اول' : 'Step 1' ?></span>
        <div class="story-step-icon" aria-hidden="true">✈️</div>
        <h3><?= $lang==='fa' ? 'تصمیم به مهاجرت' : 'The Decision to Immigrate' ?></h3>
        <p><?= $lang==='fa' ? 'سفر شما با یک تصمیم شروع می‌شود. تیم ما با مشاوره رایگان به شما کمک می‌کند مسیر درست را انتخاب کنید.' : 'Your journey begins with a decision. Our team helps you choose the right path with a free consultation.' ?></p>
      </div>

      <!-- Step 2: Choose a service -->
      <div class="story-step">
        <div class="story-step-dot" aria-hidden="true"></div>
        <span class="story-step-tag blue"><?= $lang==='fa' ? 'گام دوم' : 'Step 2' ?></span>
        <div class="story-step-icon" aria-hidden="true">📋</div>
        <h3><?= $lang==='fa' ? 'انتخاب مسیر مهاجرتی' : 'Choosing Your Immigration Path' ?></h3>
        <p><?= $lang==='fa' ? 'ویزای تحصیلی، کاری یا اقامت — ما تمام گزینه‌ها را بررسی می‌کنیم و بهترین مسیر را پیشنهاد می‌دهیم.' : 'Study visa, work permit, or residency — we review all options and recommend the best route for you.' ?></p>
      </div>

      <!-- Step 3: Select destination -->
      <div class="story-step">
        <div class="story-step-dot" aria-hidden="true"></div>
        <span class="story-step-tag"><?= $lang==='fa' ? 'گام سوم' : 'Step 3' ?></span>
        <div class="story-step-icon" aria-hidden="true">🌍</div>
        <h3><?= $lang==='fa' ? 'انتخاب کشور مقصد' : 'Selecting Your Destination' ?></h3>
        <p><?= $lang==='fa' ? 'اتریش، آلمان، ترکیه یا کشور دیگری؟ ما اطلاعات کامل ویزا و شرایط اقامت را در اختیار شما قرار می‌دهیم.' : 'Austria, Germany, Turkey or another country? We provide full visa and residency information for every destination.' ?></p>
      </div>

      <!-- Step 4: Document preparation -->
      <div class="story-step">
        <div class="story-step-dot" aria-hidden="true"></div>
        <span class="story-step-tag blue"><?= $lang==='fa' ? 'گام چهارم' : 'Step 4' ?></span>
        <div class="story-step-icon" aria-hidden="true">🗂️</div>
        <h3><?= $lang==='fa' ? 'آماده‌سازی مدارک' : 'Document Preparation' ?></h3>
        <p><?= $lang==='fa' ? 'از پاسپورت تا فرم‌های ویزا — متخصصان ما تمام مدارک را بررسی و تکمیل می‌کنند تا هیچ نقصی نداشته باشد.' : 'From passport to visa forms — our specialists review and complete all documents so nothing is missing.' ?></p>
      </div>

      <!-- Step 5: New life begins -->
      <div class="story-step">
        <div class="story-step-dot" aria-hidden="true"></div>
        <span class="story-step-tag"><?= $lang==='fa' ? 'مقصد' : 'Destination' ?></span>
        <div class="story-step-icon" aria-hidden="true">🏠</div>
        <h3><?= $lang==='fa' ? 'شروع زندگی جدید' : 'Your New Life Begins' ?></h3>
        <p><?= $lang==='fa' ? 'با دریافت ویزا، داستان جدید شما آغاز می‌شود. جهان پیوند حتی پس از مهاجرت در کنار شماست.' : "With your visa approved, your new story begins. JahanPaiwand stays by your side even after you've moved." ?></p>
      </div>

    </div><!-- /story-timeline -->

    <div class="text-center mt-12 reveal">
      <a href="<?= base_url('contact') ?>" class="btn btn-danger">
        <?= $lang==='fa' ? 'شروع سفر من' : 'Start My Journey' ?>
      </a>
    </div>

  </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     SERVICES — Choose Your Path
═══════════════════════════════════════════════════════ -->
<section class="section" id="services" style="position:relative;overflow:hidden">
  <!-- Decorative document objects for services -->
  <div class="imm-float imm-passport" style="position:absolute;top:10%;right:3%;opacity:.06" aria-hidden="true"></div>
  <div class="imm-float imm-stamp"    style="position:absolute;bottom:15%;left:2%;opacity:.07;font-size:.5rem" aria-hidden="true">VISA</div>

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
        <a href="<?= base_url('services?id=' . $s['id']) ?>" class="card-link">
          <?= $lang==='fa' ? 'بیشتر بخوانید' : 'Read More' ?> →
        </a>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-12 reveal">
      <a href="<?= base_url('services') ?>" class="btn btn-outline">
        <?= $lang==='fa' ? 'همه خدمات' : 'All Services' ?>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     COUNTRIES — Globe & Route Lines
═══════════════════════════════════════════════════════ -->
<section class="section section-light" style="position:relative;overflow:hidden">
  <!-- Globe object -->
  <div class="imm-float imm-globe" style="position:absolute;top:8%;left:2%;opacity:.1;width:120px;height:120px" aria-hidden="true"></div>
  <!-- Route dots SVG -->
  <svg class="imm-route-dots" viewBox="0 0 1200 400" style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none" aria-hidden="true">
    <path d="M 60,300 Q 300,80 600,200 Q 900,320 1140,100"
          fill="none" stroke="rgba(5,48,140,0.08)" stroke-width="1.5"
          stroke-dasharray="8,12"/>
    <circle cx="60"   cy="300" r="3" fill="var(--blue)" opacity=".25"/>
    <circle cx="600"  cy="200" r="3" fill="var(--blue)" opacity=".25"/>
    <circle cx="1140" cy="100" r="3" fill="var(--red)"  opacity=".25"/>
  </svg>

  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag blue"><?= $lang==='fa' ? 'مقاصد' : 'Destinations' ?></span>
      <h2><?= $lang==='fa' ? 'کشورهای مقصد' : 'Destination Countries' ?></h2>
      <p><?= $lang==='fa' ? 'اطلاعات ویزا و مهاجرت برای کشورهای برتر' : 'Visa and immigration info for top destinations' ?></p>
    </div>
    <?php $flags = ['Austria'=>'🇦🇹','Germany'=>'🇩🇪','Turkey'=>'🇹🇷','Iran'=>'🇮🇷']; ?>
    <div class="cards-grid">
      <?php foreach ($countries as $i => $c):
        $flag = $flags[$c['name_en']] ?? '🌍';
      ?>
      <article class="country-card reveal delay-<?= ($i % 4) + 1 ?>">
        <div class="country-card-banner" aria-hidden="true"><?= $flag ?></div>
        <div class="country-card-body">
          <h3><?= htmlspecialchars(t($c, 'name')) ?></h3>
          <p><?= htmlspecialchars(mb_substr(t($c, 'visa_info'), 0, 110)) ?>…</p>
          <a href="<?= base_url('countries?id=' . $c['id']) ?>" class="card-link" style="margin-top:14px">
            <?= $lang==='fa' ? 'جزئیات' : 'Details' ?> →
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     LATEST NEWS
═══════════════════════════════════════════════════════ -->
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
          <a href="<?= base_url('news?id=' . $n['id']) ?>" class="card-link" style="margin-top:14px">
            <?= $lang==='fa' ? 'ادامه مطلب' : 'Read More' ?> →
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-12 reveal">
      <a href="<?= base_url('news') ?>" class="btn btn-outline">
        <?= $lang==='fa' ? 'همه اخبار' : 'All Articles' ?>
      </a>
    </div>
  </div>
</section>

<!-- ═══════════════════════════════════════════════════════
     WHY JAHANPAIWAND — Compass + Trust
═══════════════════════════════════════════════════════ -->
<section class="section section-dark" style="position:relative;overflow:hidden">
  <!-- Compass object -->
  <div class="imm-float imm-compass" style="position:absolute;top:15%;right:5%;opacity:.15;width:80px;height:80px" aria-hidden="true"></div>
  <!-- Suitcase object -->
  <div class="imm-float imm-suitcase" style="position:absolute;bottom:20%;left:4%;opacity:.12" aria-hidden="true"></div>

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

<!-- ═══════════════════════════════════════════════════════
     CTA BANNER
═══════════════════════════════════════════════════════ -->
<section class="cta-banner">
  <div class="container">
    <h2><?= $lang==='fa' ? 'آماده شروع سفر خود هستید؟' : 'Ready to Start Your Journey?' ?></h2>
    <p><?= $lang==='fa' ? 'همین امروز با ما تماس بگیرید و مشاوره رایگان دریافت کنید' : 'Contact us today and get a free consultation' ?></p>
    <a href="<?= base_url('contact') ?>" class="btn btn-outline-chalk">
      <?= $lang==='fa' ? 'تماس با ما' : 'Contact Us Now' ?>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
