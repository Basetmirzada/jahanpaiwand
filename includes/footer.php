<?php
$siteName     = setting('site_title') ?: ($lang === 'fa' ? 'جهان پیوند' : 'JahanPaiwand');
$footerTagline= setting('footer_tagline') ?: ($lang === 'fa'
    ? 'مشاوره حرفه‌ای مهاجرت و ویزا برای آینده‌ای بهتر. تیم ما در کنار شماست.'
    : 'Professional immigration and visa consulting for a better future. Our team is by your side.');
$copyright    = setting('footer_copyright') ?: ($lang === 'fa'
    ? 'جهان پیوند — تمام حقوق محفوظ است'
    : 'JahanPaiwand Immigration — All rights reserved');

// Footer logo: prefer logo_footer, then logo_white, then site_logo
$_logoFooter  = setting('logo_footer');
$_logoWhite   = setting('logo_white');
$_logoPrimary = setting('site_logo');
$footerLogo   = $_logoFooter  ? base_url('uploads/' . $_logoFooter)
              : ($_logoWhite  ? base_url('uploads/' . $_logoWhite)
              : ($_logoPrimary ? base_url('uploads/' . $_logoPrimary)
              : asset('images/jahan-paiwand-logo.webp')));

// Social links
$socials = [
    'facebook'  => ['🌐', setting('social_facebook')],
    'instagram' => ['📸', setting('social_instagram')],
    'linkedin'  => ['💼', setting('social_linkedin')],
    'telegram'  => ['✈', setting('social_telegram')],
    'whatsapp'  => ['📱', setting('social_whatsapp')],
];
?>

<div class="footer-flare-bar" aria-hidden="true"></div>

<footer class="site-footer" role="contentinfo">
  <div class="container footer-grid">

    <!-- Brand -->
    <div class="footer-brand">
      <a href="<?= base_url('home') ?>" class="logo" aria-label="<?= htmlspecialchars($siteName) ?>">
        <img src="<?= htmlspecialchars($footerLogo) ?>"
             alt="<?= htmlspecialchars($siteName) ?>"
             class="logo-img"
             loading="lazy"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
        <span class="logo-fallback" aria-hidden="true">
          <span class="logo-fallback-icon">✈</span>
          <?= $lang === 'fa' ? 'جهان پیوند' : 'JahanPaiwand' ?>
        </span>
      </a>
      <p><?= htmlspecialchars($footerTagline) ?></p>
      <!-- Social Links -->
      <?php $hasSocial = array_filter($socials, fn($s) => !empty($s[1])); ?>
      <?php if ($hasSocial): ?>
      <div class="footer-social" role="list" aria-label="<?= $lang === 'fa' ? 'شبکه‌های اجتماعی' : 'Social media links' ?>">
        <?php foreach ($socials as $platform => [$icon, $url]): ?>
          <?php if ($url): ?>
          <a href="<?= htmlspecialchars($url) ?>"
             target="_blank" rel="noopener noreferrer"
             class="footer-social-link"
             aria-label="<?= ucfirst($platform) ?>"
             role="listitem"><?= $icon ?></a>
          <?php endif; ?>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Quick Links with clean URLs -->
    <div class="footer-col">
      <h4><?= $lang === 'fa' ? 'صفحات' : 'Pages' ?></h4>
      <a href="<?= base_url('services') ?>"><?=  $lang === 'fa' ? 'خدمات'     : 'Services' ?></a>
      <a href="<?= base_url('countries') ?>"><?= $lang === 'fa' ? 'کشورها'    : 'Countries' ?></a>
      <a href="<?= base_url('news') ?>"><?=      $lang === 'fa' ? 'اخبار'     : 'News' ?></a>
      <a href="<?= base_url('about') ?>"><?=     $lang === 'fa' ? 'درباره ما' : 'About Us' ?></a>
      <a href="<?= base_url('contact') ?>"><?=   $lang === 'fa' ? 'تماس'      : 'Contact' ?></a>
    </div>

    <!-- Contact Info -->
    <div class="footer-col">
      <h4><?= $lang === 'fa' ? 'تماس' : 'Contact' ?></h4>
      <?php if (setting('contact_email')): ?>
      <p>📧 <a href="mailto:<?= htmlspecialchars(setting('contact_email')) ?>" style="color:var(--slate);transition:color .2s" onmouseover="this.style.color='#fff'" onmouseout="this.style.color=''">
        <?= htmlspecialchars(setting('contact_email')) ?></a></p>
      <?php endif; ?>
      <?php if (setting('contact_phone')): ?>
      <p>📞 <?= htmlspecialchars(setting('contact_phone')) ?></p>
      <?php endif; ?>
      <?php if (setting('contact_address')): ?>
      <p>📍 <?= htmlspecialchars(setting('contact_address')) ?></p>
      <?php endif; ?>
      <?php $wd = setting('working_hours_wd'); $sat = setting('working_hours_sat'); ?>
      <?php if ($wd): ?>
      <div style="margin-top:20px;padding-top:16px;border-top:1px solid rgba(255,255,255,.07)">
        <p style="font-size:.75rem;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.4);margin-bottom:8px">
          <?= $lang === 'fa' ? 'ساعات کاری' : 'Hours' ?>
        </p>
        <p><?= htmlspecialchars($wd) ?></p>
        <?php if ($sat): ?><p><?= htmlspecialchars($sat) ?></p><?php endif; ?>
      </div>
      <?php endif; ?>
    </div>

  </div>

  <!-- Footer Bottom -->
  <div class="container footer-bottom">
    <p>&copy; <?= date('Y') ?> <?= htmlspecialchars($copyright) ?></p>
    <span style="display:flex;gap:12px">
      <a href="<?= base_url('privacy') ?>" style="color:var(--slate-dark);font-size:.75rem"><?= $lang === 'fa' ? 'حریم خصوصی' : 'Privacy' ?></a>
      <a href="<?= base_url('terms') ?>" style="color:var(--slate-dark);font-size:.75rem"><?= $lang === 'fa' ? 'شرایط استفاده' : 'Terms' ?></a>
    </span>
    <a href="<?= base_url('admin/login') ?>" style="color:var(--slate-dark);font-size:.75rem">
      <?= $lang === 'fa' ? 'پنل مدیریت' : 'Admin' ?>
    </a>
  </div>
</footer>

<aside class="ai-chat" id="aiChat" data-endpoint="<?= htmlspecialchars(base_url('api/ai-chat.php')) ?>" lang="<?= $lang ?>" dir="<?= $dir ?>" aria-label="<?= $lang === 'fa' ? 'مشاور هوشمند جهان پیوند' : 'JahanPaiwand AI Consultant' ?>">
  <button class="ai-chat-launcher" id="aiChatLauncher" type="button" aria-controls="aiChatPanel" aria-expanded="false">
    <span aria-hidden="true">💬</span>
    <span><?= $lang === 'fa' ? 'پرسش از مشاور هوشمند' : 'Ask the AI consultant' ?></span>
  </button>
  <div class="ai-chat-panel" id="aiChatPanel" hidden>
    <div class="ai-chat-header">
      <div>
        <strong><?= $lang === 'fa' ? 'مشاور هوشمند جهان پیوند' : 'JahanPaiwand AI Consultant' ?></strong>
        <small><?= $lang === 'fa' ? 'راهنمایی عمومی؛ جایگزین مشاوره رسمی نیست' : 'General guidance, not official advice' ?></small>
      </div>
      <button type="button" id="aiChatClose" class="ai-chat-icon" aria-label="<?= $lang === 'fa' ? 'بستن گفتگو' : 'Close chat' ?>">×</button>
    </div>
    <div class="ai-chat-messages" id="aiChatMessages" role="log" aria-live="polite">
      <div class="ai-message ai-message-assistant">
        <?= $lang === 'fa'
          ? 'سلام. من می‌توانم درباره مسیرهای عمومی مهاجرت، سفر و انتخاب کشور راهنمایی بدم. برای پرونده شخصی، با مشاور انسانی در ارتباط باشید.'
          : 'Hello. I can provide general travel and immigration guidance. For personal advice, please contact a JahanPaiwand consultant.' ?>
      </div>
      <div class="ai-suggestions" aria-label="<?= $lang === 'fa' ? 'پرسش‌های پیشنهادی' : 'Suggested questions' ?>">
        <button type="button" data-question="<?= $lang === 'fa' ? 'برای ویزای تحصیلی چه مدارک عمومی نیاز است؟' : 'What documents are commonly needed for a student visa?' ?>">
          <?= $lang === 'fa' ? 'ویزای تحصیلی' : 'Student visa' ?>
        </button>
        <button type="button" data-question="<?= $lang === 'fa' ? 'برای یک کشور مشخص چه اطلاعاتی لازم است؟' : 'What information do I need for a destination country?' ?>">
          <?= $lang === 'fa' ? 'کشور مقصد' : 'Destination country' ?>
        </button>
        <button type="button" data-question="<?= $lang === 'fa' ? 'می‌خواهم با مشاور انسانی ارتباط بگیرم.' : 'I want to contact a human consultant.' ?>">
          <?= $lang === 'fa' ? 'درخواست مشاوره' : 'Request consultation' ?>
        </button>
      </div>
    </div>
    <form class="ai-chat-form" id="aiChatForm">
      <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
      <label class="sr-only" for="aiChatInput"><?= $lang === 'fa' ? 'پیام شما' : 'Your message' ?></label>
      <textarea id="aiChatInput" name="message" rows="1" maxlength="2000" required
        placeholder="<?= $lang === 'fa' ? 'سوال خود را بنویسید...' : 'Write your question...' ?>"></textarea>
      <button type="submit" id="aiChatSend" aria-label="<?= $lang === 'fa' ? 'ارسال' : 'Send' ?>">↑</button>
    </form>
    <button type="button" class="ai-chat-clear" id="aiChatClear"><?= $lang === 'fa' ? 'شروع گفتگوی تازه' : 'Start a new conversation' ?></button>
  </aside>

<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
