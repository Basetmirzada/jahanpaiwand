<?php
$logoSrc  = setting('site_logo') ? base_url('uploads/' . setting('site_logo')) : asset('images/logo.png');
$siteName = setting('site_title') ?: ($lang === 'fa' ? 'جهان پیوند' : 'JahanPaiwand');
?>

<!-- Footer flare gradient bar -->
<div class="footer-flare-bar" aria-hidden="true"></div>

<footer class="site-footer" role="contentinfo">
  <div class="container footer-grid">

    <!-- Brand -->
    <div class="footer-brand">
      <a href="<?= base_url('index.php') ?>" class="logo" aria-label="<?= htmlspecialchars($siteName) ?>">
        <img src="<?= htmlspecialchars($logoSrc) ?>"
             alt="<?= htmlspecialchars($siteName) ?>"
             class="logo-img"
             loading="lazy"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
        <span class="logo-fallback" aria-hidden="true">
          <span class="logo-fallback-icon">✈</span>
          <?= $lang === 'fa' ? 'جهان پیوند' : 'JahanPaiwand' ?>
        </span>
      </a>
      <p>
        <?= $lang === 'fa'
          ? 'مشاوره حرفه‌ای مهاجرت و ویزا برای آینده‌ای بهتر. تیم ما در کنار شماست.'
          : 'Professional immigration and visa consulting for a better future. Our team is by your side.'
        ?>
      </p>
    </div>

    <!-- Quick Links -->
    <div class="footer-col">
      <h4><?= $lang === 'fa' ? 'صفحات' : 'Pages' ?></h4>
      <a href="<?= base_url('services.php') ?>"><?=  $lang === 'fa' ? 'خدمات'     : 'Services' ?></a>
      <a href="<?= base_url('countries.php') ?>"><?= $lang === 'fa' ? 'کشورها'    : 'Countries' ?></a>
      <a href="<?= base_url('news.php') ?>"><?=      $lang === 'fa' ? 'اخبار'     : 'News' ?></a>
      <a href="<?= base_url('about.php') ?>"><?=     $lang === 'fa' ? 'درباره ما' : 'About Us' ?></a>
      <a href="<?= base_url('contact.php') ?>"><?=   $lang === 'fa' ? 'تماس'      : 'Contact' ?></a>
    </div>

    <!-- Contact Info -->
    <div class="footer-col">
      <h4><?= $lang === 'fa' ? 'تماس' : 'Contact' ?></h4>
      <p>📧 <?= htmlspecialchars(setting('contact_email')) ?></p>
      <p>📞 <?= htmlspecialchars(setting('contact_phone')) ?></p>
      <p>📍 <?= htmlspecialchars(setting('contact_address')) ?></p>
    </div>

  </div>

  <!-- Footer Bottom -->
  <div class="container footer-bottom">
    <p>&copy; <?= date('Y') ?> <?= $lang === 'fa' ? 'جهان پیوند — تمام حقوق محفوظ است' : 'JahanPaiwand Immigration — All rights reserved' ?></p>
    <a href="<?= base_url('admin/login.php') ?>" style="color:var(--slate-dark);font-size:.75rem">
      <?= $lang === 'fa' ? 'پنل مدیریت' : 'Admin' ?>
    </a>
  </div>
</footer>

<script src="<?= asset('js/main.js') ?>" defer></script>
</body>
</html>
