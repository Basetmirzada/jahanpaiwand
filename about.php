<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';
include 'includes/header.php';
?>

<section class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang==='fa' ? 'درباره ما' : 'About Us' ?></div>
    <h1><?= $lang==='fa' ? 'داستان جهان پیوند' : 'The JahanPaiwand Story' ?></h1>
    <p><?= $lang==='fa' ? 'ماموریت، چشم‌انداز و ارزش‌های ما' : 'Our mission, vision and values' ?></p>
  </div>
</section>

<!-- MISSION -->
<section class="section">
  <div class="container">
    <div class="about-split">
      <div class="about-visual reveal-left" aria-hidden="true">✈️</div>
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
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="section section-blue">
  <div class="container">
    <div class="grid-4" style="text-align:center">
      <div class="reveal"><div style="font-size:3.2rem;font-weight:900;color:#fff;line-height:1">500+</div><div style="color:rgba(255,255,255,.7);font-size:.75rem;text-transform:uppercase;letter-spacing:1.2px;margin-top:8px"><?= $lang==='fa' ? 'مشتری موفق' : 'Happy Clients' ?></div></div>
      <div class="reveal delay-1"><div style="font-size:3.2rem;font-weight:900;color:#fff;line-height:1">15+</div><div style="color:rgba(255,255,255,.7);font-size:.75rem;text-transform:uppercase;letter-spacing:1.2px;margin-top:8px"><?= $lang==='fa' ? 'سال تجربه' : 'Years Experience' ?></div></div>
      <div class="reveal delay-2"><div style="font-size:3.2rem;font-weight:900;color:#fff;line-height:1">20+</div><div style="color:rgba(255,255,255,.7);font-size:.75rem;text-transform:uppercase;letter-spacing:1.2px;margin-top:8px"><?= $lang==='fa' ? 'کشور' : 'Countries' ?></div></div>
      <div class="reveal delay-3"><div style="font-size:3.2rem;font-weight:900;color:var(--red);line-height:1">98%</div><div style="color:rgba(255,255,255,.7);font-size:.75rem;text-transform:uppercase;letter-spacing:1.2px;margin-top:8px"><?= $lang==='fa' ? 'نرخ موفقیت' : 'Success Rate' ?></div></div>
    </div>
  </div>
</section>

<!-- VALUES -->
<section class="section section-light">
  <div class="container">
    <div class="section-header reveal">
      <span class="section-tag blue"><?= $lang==='fa' ? 'ارزش‌های ما' : 'Our Values' ?></span>
      <h2><?= $lang==='fa' ? 'آنچه ما را متمایز می‌کند' : 'What Sets Us Apart' ?></h2>
    </div>
    <div class="trust-grid">
      <div class="trust-item reveal">        <span class="trust-icon">🌟</span><h4><?= $lang==='fa' ? 'کیفیت'   : 'Quality'  ?></h4><p><?= $lang==='fa' ? 'بهترین خدمات برای هر مشتری'             : 'Best service for every client'             ?></p></div>
      <div class="trust-item reveal delay-1"><span class="trust-icon">🛡️</span><h4><?= $lang==='fa' ? 'امنیت'   : 'Security' ?></h4><p><?= $lang==='fa' ? 'حفاظت کامل از اطلاعات شخصی'            : 'Complete protection of personal data'      ?></p></div>
      <div class="trust-item reveal delay-2"><span class="trust-icon">❤️</span><h4><?= $lang==='fa' ? 'مراقبت'  : 'Care'     ?></h4><p><?= $lang==='fa' ? 'توجه به نیازهای فردی هر مشتری'          : "Attention to each client's individual needs" ?></p></div>
      <div class="trust-item reveal delay-3"><span class="trust-icon">🌱</span><h4><?= $lang==='fa' ? 'رشد'     : 'Growth'   ?></h4><p><?= $lang==='fa' ? 'کمک به رشد و پیشرفت شما'                : 'Helping your growth and progress'          ?></p></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-banner cta-navy">
  <div class="container">
    <h2><?= $lang==='fa' ? 'آماده همکاری با ما هستید؟' : 'Ready to Work With Us?' ?></h2>
    <p><?= $lang==='fa' ? 'با تیم جهان پیوند تماس بگیرید' : 'Get in touch with the JahanPaiwand team' ?></p>
    <a href="<?= base_url('contact.php') ?>" class="btn btn-danger">
      <?= $lang==='fa' ? 'تماس با ما' : 'Contact Us' ?>
    </a>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
