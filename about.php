<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';

$aboutImg = setting('about_image') ? base_url('uploads/' . setting('about_image')) : '';
include 'includes/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero" style="position:relative;overflow:hidden">
  <!-- Decorative compass + route elements -->
  <div class="imm-float imm-compass"  style="position:absolute;top:20%;right:6%;opacity:.18;width:60px;height:60px" aria-hidden="true"></div>
  <div class="imm-float imm-passport" style="position:absolute;bottom:18%;left:5%;opacity:.14" aria-hidden="true"></div>
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang==='fa' ? 'درباره ما' : 'About Us' ?></div>
    <h1><?= $lang==='fa' ? 'داستان جهان پیوند' : 'The JahanPaiwand Story' ?></h1>
    <p><?= $lang==='fa' ? 'ماموریت، چشم‌انداز و ارزش‌های ما' : 'Our mission, vision and values' ?></p>
  </div>
</section>

<!-- ═══ MISSION SPLIT ═══ -->
<section class="section">
  <div class="container">
    <div class="about-split">

      <!-- Dynamic about image or animated fallback -->
      <div class="about-visual reveal-left">
        <?php if ($aboutImg): ?>
          <img src="<?= htmlspecialchars($aboutImg) ?>"
               alt="<?= $lang==='fa' ? 'تصویر درباره جهان پیوند' : 'About JahanPaiwand' ?>"
               style="width:100%;height:100%;object-fit:cover;border-radius:var(--radius-xl)"
               loading="lazy">
        <?php else: ?>
          <!-- Animated placeholder with immigration map decoration -->
          <svg viewBox="0 0 400 460" xmlns="http://www.w3.org/2000/svg"
               style="width:80%;max-width:320px;opacity:.55" aria-hidden="true">
            <!-- Globe circles -->
            <circle cx="200" cy="200" r="150" fill="none" stroke="rgba(255,255,255,.15)" stroke-width="1.5"/>
            <ellipse cx="200" cy="200" rx="150" ry="60" fill="none" stroke="rgba(255,255,255,.10)" stroke-width="1"/>
            <line x1="50" y1="200" x2="350" y2="200" stroke="rgba(255,255,255,.10)" stroke-width="1"/>
            <line x1="200" y1="50"  x2="200" y2="350" stroke="rgba(255,255,255,.10)" stroke-width="1"/>
            <!-- Latitude rings -->
            <ellipse cx="200" cy="130" rx="120" ry="38" fill="none" stroke="rgba(255,255,255,.07)" stroke-width="1"/>
            <ellipse cx="200" cy="270" rx="120" ry="38" fill="none" stroke="rgba(255,255,255,.07)" stroke-width="1"/>
            <!-- Route dots -->
            <circle cx="130" cy="170" r="5" fill="#BD031A" opacity=".8"/>
            <circle cx="250" cy="220" r="5" fill="#BD031A" opacity=".8"/>
            <circle cx="200" cy="140" r="4" fill="rgba(255,255,255,.6)" opacity=".6"/>
            <!-- Route line -->
            <path d="M130,170 Q190,130 250,220" fill="none" stroke="rgba(5,48,140,.8)" stroke-width="2" stroke-dasharray="6,4"/>
            <!-- Airplane -->
            <text x="183" y="158" font-size="22" fill="white" opacity=".9">✈</text>
            <!-- Brand name -->
            <text x="200" y="420" text-anchor="middle" font-size="18" fill="rgba(255,255,255,.5)"
                  font-family="'Plus Jakarta Sans',sans-serif" font-weight="700" letter-spacing="1">JahanPaiwand</text>
          </svg>
        <?php endif; ?>
      </div>

      <!-- Mission text -->
      <div class="about-text reveal-right">
        <span class="section-tag"><?= $lang==='fa' ? 'ماموریت ما' : 'Our Mission' ?></span>
        <h2><?= $lang==='fa' ? 'ساده‌سازی مهاجرت برای همه' : 'Making Immigration Simple for Everyone' ?></h2>
        <p><?= htmlspecialchars(setting('about_mission')) ?></p>
        <p>
          <?= $lang==='fa'
            ? 'تیم ما از متخصصان باتجربه تشکیل شده که در هر مرحله از فرآیند مهاجرت در کنار شما هستند. از اولین مشاوره تا دریافت ویزا، ما همراه شما هستیم.'
            : 'Our team of experienced professionals stands by you at every step — from the first consultation to receiving your visa, we are with you.'
          ?>
        </p>
        <div class="values-list">
          <div class="value-item">
            <div class="value-dot" aria-hidden="true"></div>
            <div>
              <h4><?= $lang==='fa' ? 'تخصص و دانش' : 'Expertise & Knowledge' ?></h4>
              <p><?= $lang==='fa' ? 'دانش عمیق در قوانین مهاجرتی بین‌المللی' : 'Deep knowledge of international immigration laws' ?></p>
            </div>
          </div>
          <div class="value-item">
            <div class="value-dot" aria-hidden="true"></div>
            <div>
              <h4><?= $lang==='fa' ? 'صداقت و شفافیت' : 'Integrity & Transparency' ?></h4>
              <p><?= $lang==='fa' ? 'شفافیت کامل در تمام مراحل و هزینه‌ها' : 'Full transparency in all steps and costs' ?></p>
            </div>
          </div>
          <div class="value-item">
            <div class="value-dot" aria-hidden="true"></div>
            <div>
              <h4><?= $lang==='fa' ? 'سرعت و کارایی' : 'Speed & Efficiency' ?></h4>
              <p><?= $lang==='fa' ? 'پردازش سریع پرونده‌ها بدون تأخیر' : 'Fast case processing without delays' ?></p>
            </div>
          </div>
        </div>
        <div style="margin-top:32px;display:flex;gap:14px;flex-wrap:wrap">
          <a href="<?= base_url('contact') ?>" class="btn btn-danger">
            <?= $lang==='fa' ? 'مشاوره رایگان' : 'Free Consultation' ?>
          </a>
          <a href="<?= base_url('services') ?>" class="btn btn-outline">
            <?= $lang==='fa' ? 'خدمات ما' : 'Our Services' ?>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ═══ ANIMATED STATS ═══ -->
<section class="section section-blue" style="position:relative;overflow:hidden">
  <!-- Globe decoration -->
  <div class="imm-float imm-globe" style="position:absolute;top:5%;right:3%;opacity:.12;width:100px;height:100px" aria-hidden="true"></div>

  <div class="container">
    <div class="grid-4" style="text-align:center" role="list">
      <div class="reveal" role="listitem">
        <div class="stat-num" data-target="500" data-suffix="+" style="font-size:3.2rem;font-weight:900;color:#fff;line-height:1" aria-label="500+ happy clients">0</div>
        <div style="color:rgba(255,255,255,.7);font-size:.75rem;text-transform:uppercase;letter-spacing:1.2px;margin-top:8px">
          <?= $lang==='fa' ? 'مشتری موفق' : 'Happy Clients' ?>
        </div>
      </div>
      <div class="reveal delay-1" role="listitem">
        <div class="stat-num" data-target="15" data-suffix="+" style="font-size:3.2rem;font-weight:900;color:#fff;line-height:1" aria-label="15+ years experience">0</div>
        <div style="color:rgba(255,255,255,.7);font-size:.75rem;text-transform:uppercase;letter-spacing:1.2px;margin-top:8px">
          <?= $lang==='fa' ? 'سال تجربه' : 'Years Experience' ?>
        </div>
      </div>
      <div class="reveal delay-2" role="listitem">
        <div class="stat-num" data-target="20" data-suffix="+" style="font-size:3.2rem;font-weight:900;color:#fff;line-height:1" aria-label="20+ countries">0</div>
        <div style="color:rgba(255,255,255,.7);font-size:.75rem;text-transform:uppercase;letter-spacing:1.2px;margin-top:8px">
          <?= $lang==='fa' ? 'کشور' : 'Countries' ?>
        </div>
      </div>
      <div class="reveal delay-3" role="listitem">
        <div class="stat-num" data-target="98" data-suffix="%" style="font-size:3.2rem;font-weight:900;color:var(--red);line-height:1" aria-label="98% success rate">0</div>
        <div style="color:rgba(255,255,255,.7);font-size:.75rem;text-transform:uppercase;letter-spacing:1.2px;margin-top:8px">
          <?= $lang==='fa' ? 'نرخ موفقیت' : 'Success Rate' ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══ VALUES ═══ -->
<section class="section section-light">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag blue"><?= $lang==='fa' ? 'ارزش‌های ما' : 'Our Values' ?></span>
      <h2><?= $lang==='fa' ? 'آنچه ما را متمایز می‌کند' : 'What Sets Us Apart' ?></h2>
    </div>
    <div class="trust-grid">
      <div class="trust-item reveal">
        <span class="trust-icon">🌟</span>
        <h4><?= $lang==='fa' ? 'کیفیت' : 'Quality' ?></h4>
        <p><?= $lang==='fa' ? 'بهترین خدمات برای هر مشتری' : 'Best service for every client' ?></p>
      </div>
      <div class="trust-item reveal delay-1">
        <span class="trust-icon">🛡️</span>
        <h4><?= $lang==='fa' ? 'امنیت' : 'Security' ?></h4>
        <p><?= $lang==='fa' ? 'حفاظت کامل از اطلاعات شخصی' : 'Complete protection of personal data' ?></p>
      </div>
      <div class="trust-item reveal delay-2">
        <span class="trust-icon">❤️</span>
        <h4><?= $lang==='fa' ? 'مراقبت' : 'Care' ?></h4>
        <p><?= $lang==='fa' ? 'توجه به نیازهای فردی هر مشتری' : "Attention to each client's individual needs" ?></p>
      </div>
      <div class="trust-item reveal delay-3">
        <span class="trust-icon">🌱</span>
        <h4><?= $lang==='fa' ? 'رشد' : 'Growth' ?></h4>
        <p><?= $lang==='fa' ? 'کمک به رشد و پیشرفت شما' : 'Helping your growth and progress' ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ TEAM / PROCESS strip ═══ -->
<section class="section">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag"><?= $lang==='fa' ? 'فرآیند ما' : 'Our Process' ?></span>
      <h2><?= $lang==='fa' ? 'چگونه کار می‌کنیم؟' : 'How We Work' ?></h2>
      <p><?= $lang==='fa' ? 'فرآیند شفاف، سریع و حرفه‌ای' : 'Transparent, fast and professional process' ?></p>
    </div>
    <div class="cards-grid">
      <div class="card reveal delay-1" style="border-top:3px solid var(--blue);text-align:center">
        <div class="card-icon" style="font-size:2.8rem">💬</div>
        <h3><?= $lang==='fa' ? '۱. مشاوره اولیه' : '1. Initial Consultation' ?></h3>
        <p><?= $lang==='fa' ? 'جلسه رایگان برای بررسی وضعیت و اهداف شما' : 'Free session to review your situation and goals' ?></p>
      </div>
      <div class="card reveal delay-2" style="border-top:3px solid var(--red);text-align:center">
        <div class="card-icon" style="font-size:2.8rem">🗂️</div>
        <h3><?= $lang==='fa' ? '۲. آماده‌سازی پرونده' : '2. Case Preparation' ?></h3>
        <p><?= $lang==='fa' ? 'جمع‌آوری و بررسی تمام مدارک لازم' : 'Collection and review of all required documents' ?></p>
      </div>
      <div class="card reveal delay-3" style="border-top:3px solid var(--blue);text-align:center">
        <div class="card-icon" style="font-size:2.8rem">✈️</div>
        <h3><?= $lang==='fa' ? '۳. ارسال و پیگیری' : '3. Submission & Follow-up' ?></h3>
        <p><?= $lang==='fa' ? 'ارسال پرونده و پیگیری تا دریافت نتیجه نهایی' : 'Application submitted and tracked until final result' ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ CTA ═══ -->
<section class="cta-banner cta-navy">
  <div class="container">
    <h2><?= $lang==='fa' ? 'آماده همکاری با ما هستید؟' : 'Ready to Work With Us?' ?></h2>
    <p><?= $lang==='fa' ? 'با تیم جهان پیوند تماس بگیرید' : 'Get in touch with the JahanPaiwand team' ?></p>
      <a href="<?= base_url('contact') ?>" class="btn btn-danger">
      <?= $lang==='fa' ? 'تماس با ما' : 'Contact Us' ?>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
