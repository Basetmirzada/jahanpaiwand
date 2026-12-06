<?php
require_once 'includes/db.php';
require_once 'includes/lang.php';
include 'includes/header.php';
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang === 'fa' ? 'شفافیت و حریم خصوصی' : 'Transparency and privacy' ?></div>
    <h1><?= $lang === 'fa' ? 'سیاست حریم خصوصی' : 'Privacy Policy' ?></h1>
  </div>
</section>
<section class="section">
  <div class="container-sm detail-body">
    <?php if ($lang === 'fa'): ?>
      <p>جهان پیوند اطلاعات ارسال‌شده از طریق فرم تماس را برای پاسخ‌گویی و هماهنگی درخواست مشاوره استفاده می‌کند. اطلاعاتی مانند نام، ایمیل، شماره تلفن، کشور مقصد و پیام فقط تا حد لازم پردازش می‌شوند.</p>
      <h2>مشاور هوشمند</h2>
      <p>گفتگو با مشاور هوشمند باید در حد سوالات عمومی نگهداری شود. لطفاً شماره پاسپورت، اسکن مدارک، اطلاعات بانکی یا سایر داده‌های حساس را وارد نکنید. گفتگوها صرفاً برای ارائه پاسخ و کنترل استفاده کوتاه‌مدت نگهداری می‌شوند.</p>
      <h2>ذخیره‌سازی و حذف</h2>
      <p>برای اصلاح، حذف یا پرسش درباره اطلاعات تماس، از طریق صفحه تماس درخواست خود را ارسال کنید.</p>
      <h2>خدمات خارجی</h2>
      <p>وقتی هوش مصنوعی فعال باشد، متن سوال ممکن است برای پردازش به ارائه‌دهنده انتخاب‌شده ارسال شود. هیچ کلید API در مرورگر در اختیار قرار نمی‌گیرد.</p>
    <?php else: ?>
      <p>JahanPaiwand uses information submitted through the contact form to respond to inquiries and coordinate consultation requests. Name, email, phone number, destination country, and message are processed only for this purpose.</p>
      <h2>AI Consultant</h2>
      <p>Use the AI consultant for general questions only. Do not enter passport numbers, identity scans, bank details, or other sensitive information. Conversations are retained only for short-term response and usage-control purposes.</p>
      <h2>Storage and Removal</h2>
      <p>To request correction or removal of contact information, use the website contact form.</p>
      <h2>External Services</h2>
      <p>When AI is enabled, submitted questions may be sent to the selected provider for processing. API keys are never placed in browser-facing code.</p>
    <?php endif; ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>
