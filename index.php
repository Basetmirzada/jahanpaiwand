<?php
require_once 'includes/db.php';
require_once 'includes/lang.php';

$services   = $pdo->query("SELECT * FROM services WHERE active=1 ORDER BY sort_order LIMIT 6")->fetchAll();
$countries  = $pdo->query("SELECT * FROM countries WHERE active=1 LIMIT 4")->fetchAll();
$latestNews = $pdo->query("SELECT * FROM news WHERE active=1 ORDER BY created_at DESC LIMIT 3")->fetchAll();

$heroBg    = setting('hero_bg')    ? base_url('uploads/' . setting('hero_bg'))    : '';
$heroImage = setting('hero_image') ? base_url('uploads/' . setting('hero_image')) : '';
$heroImageMobile = setting('hero_image_mobile') ? base_url('uploads/' . setting('hero_image_mobile')) : '';
$heroImageAlt = setting('hero_image_alt');
$heroTitle = setting('hero_title');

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
      <?php if ($heroTitle): ?>
        <?= htmlspecialchars($heroTitle) ?>
      <?php elseif ($lang==='fa'): ?>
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
    <!-- Transparent service principles; numbers are shown only when verified -->
    <div class="hero-stats" role="list">
      <div class="stat" role="listitem">
        <div class="stat-num" aria-hidden="true">✦</div>
        <div class="stat-label"><?= $lang==='fa' ? 'راهنمایی قابل بررسی' : 'Reviewable guidance' ?></div>
      </div>
      <div class="stat" role="listitem">
        <div class="stat-num" aria-hidden="true">RTL</div>
        <div class="stat-label"><?= $lang==='fa' ? 'فارسی و دری' : 'Persian and Dari' ?></div>
      </div>
      <div class="stat" role="listitem">
        <div class="stat-num" aria-hidden="true">↗</div>
        <div class="stat-label"><?= $lang==='fa' ? 'ارتباط با مشاور' : 'Human consultant' ?></div>
      </div>
    </div>
  </div>

  <figure class="hero-visual<?= $heroImageMobile ? ' has-mobile-image' : '' ?>"<?= $heroImageAlt ? '' : ' aria-hidden="true"' ?>>
    <?php if ($heroImage || $heroImageMobile): ?>
    <picture>
      <?php if ($heroImage && $heroImageMobile): ?>
      <source media="(max-width: 768px)" srcset="<?= htmlspecialchars($heroImageMobile, ENT_QUOTES, 'UTF-8') ?>">
      <?php endif; ?>
    <img
      src="<?= htmlspecialchars($heroImage ?: $heroImageMobile, ENT_QUOTES, 'UTF-8') ?>"
      alt="<?= htmlspecialchars($heroImageAlt, ENT_QUOTES, 'UTF-8') ?>"
      width="1200"
      height="1000"
      fetchpriority="high"
      decoding="async">
    </picture>
    <?php else: ?>
    <div class="hero-map-art">
      <img src="<?= htmlspecialchars(asset('images/world-map.svg'), ENT_QUOTES, 'UTF-8') ?>" alt="" width="1200" height="800">
      <span class="hero-map-orbit" aria-hidden="true"></span>
    </div>
    <?php endif; ?>
    <span class="hero-visual-accent" aria-hidden="true"></span>
  </figure>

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
        <p><?= $lang==='fa' ? 'سفر شما با یک هدف شروع می‌شود. تیم ما در فهم گزینه‌ها و آماده‌سازی پرونده کنار شماست.' : 'Your journey begins with a goal. Our team helps you understand your options and prepare a complete case.' ?></p>
      </div>

      <!-- Step 2: Choose a service -->
      <div class="story-step">
        <div class="story-step-dot" aria-hidden="true"></div>
        <span class="story-step-tag blue"><?= $lang==='fa' ? 'گام دوم' : 'Step 2' ?></span>
        <div class="story-step-icon" aria-hidden="true">📋</div>
        <h3><?= $lang==='fa' ? 'انتخاب مسیر مهاجرتی' : 'Choosing Your Immigration Path' ?></h3>
        <p><?= $lang==='fa' ? 'ویزای تحصیلی، مجوز کار یا اقامت — گزینه‌ها با توجه به شرایط و هدف شما بررسی می‌شوند.' : 'Study visas, work permits, and residency — options are reviewed according to your situation and goals.' ?></p>
      </div>

      <!-- Step 3: Select destination -->
      <div class="story-step">
        <div class="story-step-dot" aria-hidden="true"></div>
        <span class="story-step-tag"><?= $lang==='fa' ? 'گام سوم' : 'Step 3' ?></span>
        <div class="story-step-icon" aria-hidden="true">🌍</div>
        <h3><?= $lang==='fa' ? 'انتخاب کشور مقصد' : 'Selecting Your Destination' ?></h3>
        <p><?= $lang==='fa' ? 'کشور مقصد را با توجه به شرایط، هدف و الزامات رسمی بررسی کنید.' : 'Compare destination options according to your circumstances and the latest official requirements.' ?></p>
      </div>

      <!-- Step 4: Document preparation -->
      <div class="story-step">
        <div class="story-step-dot" aria-hidden="true"></div>
        <span class="story-step-tag blue"><?= $lang==='fa' ? 'گام چهارم' : 'Step 4' ?></span>
        <div class="story-step-icon" aria-hidden="true">🗂️</div>
        <h3><?= $lang==='fa' ? 'آماده‌سازی مدارک' : 'Document Preparation' ?></h3>
        <p><?= $lang==='fa' ? 'مدارک و فرم‌ها را بر اساس فهرست مربوط بررسی کنید و آن‌ها را سازمان‌دهی کنید.' : 'Review and organize application documents and forms against the requirements applicable to your case.' ?></p>
      </div>

      <!-- Step 5: New life begins -->
      <div class="story-step">
        <div class="story-step-dot" aria-hidden="true"></div>
        <span class="story-step-tag"><?= $lang==='fa' ? 'مقصد' : 'Destination' ?></span>
        <div class="story-step-icon" aria-hidden="true">🏠</div>
        <h3><?= $lang==='fa' ? 'شروع زندگی جدید' : 'Your New Life Begins' ?></h3>
        <p><?= $lang==='fa' ? 'نتیجه نهایی به تصمیم مسئول مربوط بستگی دارد. جهان پیوند تا حد توافق‌شده در پیگیری و مشاوره همراه شماست.' : 'The final decision belongs to the relevant authority. JahanPaiwand provides agreed follow-up and consulting support.' ?></p>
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
        <h4><?= $lang==='fa' ? 'بررسی پرونده' : 'Case Review' ?></h4>
        <p><?= $lang==='fa' ? 'توضیح گزینه‌ها و شرایط قابل کاربرد' : 'Review of applicable options and conditions' ?></p>
      </div>
      <div class="trust-item reveal delay-1">
        <span class="trust-icon">🔒</span>
        <h4><?= $lang==='fa' ? 'امن و مطمئن' : 'Safe & Reliable' ?></h4>
        <p><?= $lang==='fa' ? 'اطلاعات شما کاملاً محرمانه است' : 'Your information is completely confidential' ?></p>
      </div>
      <div class="trust-item reveal delay-2">
        <span class="trust-icon">🌍</span>
        <h4><?= $lang==='fa' ? 'اطلاعات مقصد' : 'Destination Information' ?></h4>
        <p><?= $lang==='fa' ? 'راهنمایی برای مقاصد فعال در خدمات سایت' : 'Guidance for destinations listed by JahanPaiwand' ?></p>
      </div>
      <div class="trust-item reveal delay-3">
        <span class="trust-icon">💬</span>
        <h4><?= $lang==='fa' ? 'ارتباط انسانی' : 'Human Support' ?></h4>
        <p><?= $lang==='fa' ? 'کمک در ساعات کاری اعلام‌شده' : 'Support during the published working hours' ?></p>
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
