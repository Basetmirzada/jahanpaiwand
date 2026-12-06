<?php
require_once 'includes/db.php';
require_once 'includes/lang.php';
include 'includes/header.php';
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang === 'fa' ? 'شرایط استفاده' : 'Website terms' ?></div>
    <h1><?= $lang === 'fa' ? 'شرایط و محدودیت‌ها' : 'Terms and Limitations' ?></h1>
  </div>
</section>
<section class="section">
  <div class="container-sm detail-body">
    <?php if ($lang === 'fa'): ?>
      <p>اطلاعات این وب‌سایت به‌صورت عمومی و آموزشی ارائه می‌شود و جایگزین مشاوره حقوقی، رسمی یا تأیید از اداره مهاجرت، سفارت یا نهاد دانشگاهی نیست.</p>
      <h2>اطلاعات تغییرپذیر</h2>
      <p>قوانین مهاجرت، ویزا، هزینه‌ها و زمان‌ها ممکن است تغییر کنند. پیش از اقدام، اطلاعات را از وب‌سایت رسمی کشور و نهاد مربوط تأیید کنید.</p>
      <h2>مشاور هوشمند</h2>
      <p>پاسخ‌های هوش مصنوعی ممکن است ناقص یا نامطمئن باشند. در هر پرونده شخصی، کارشناس انسانی یا منبع رسمی معتبر باید بررسی نهایی انجام دهد.</p>
    <?php else: ?>
      <p>Website content is general and educational. It is not a substitute for legal, official, or individualized advice from a migration authority, embassy, or educational institution.</p>
      <h2>Changing Requirements</h2>
      <p>Immigration, visa, fee, and processing rules may change. Verify information with the relevant government or institution before acting.</p>
      <h2>AI Consultant</h2>
      <p>AI responses may be incomplete or uncertain. A qualified human consultant or the relevant official source must review any individual case.</p>
    <?php endif; ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
