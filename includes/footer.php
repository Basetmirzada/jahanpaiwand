<div class="footer-flare-bar"></div>
<footer class="site-footer">
  <div class="container footer-grid">
    <div class="footer-brand">
      <a href="<?= base_url('index.php') ?>" class="logo">
        <img src="<?= asset('images/logo.png') ?>"
             alt="Raham Travel Agency"
             class="logo-img"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
        <span class="logo-fallback" style="display:none;align-items:center;gap:8px;color:#fff;font-size:1.3rem;font-weight:900">
          <span style="color:var(--flare)">✈</span> Raham
        </span>
      </a>
      <p><?= $lang==='fa'?'مشاوره حرفه‌ای مهاجرت برای آینده‌ای بهتر. تیم ما در کنار شماست.':'Professional immigration consulting for a better future. Our team is by your side.' ?></p>    </div>
    <div class="footer-col">
      <h4><?= $lang==='fa'?'صفحات':'Pages' ?></h4>
      <a href="<?= base_url('services.php') ?>"><?= $lang==='fa'?'خدمات':'Services' ?></a>
      <a href="<?= base_url('countries.php') ?>"><?= $lang==='fa'?'کشورها':'Countries' ?></a>
      <a href="<?= base_url('news.php') ?>"><?= $lang==='fa'?'اخبار':'News' ?></a>
      <a href="<?= base_url('about.php') ?>"><?= $lang==='fa'?'درباره ما':'About Us' ?></a>
      <a href="<?= base_url('contact.php') ?>"><?= $lang==='fa'?'تماس':'Contact' ?></a>
    </div>
    <div class="footer-col">
      <h4><?= $lang==='fa'?'تماس':'Contact' ?></h4>
      <p>📧 <?= htmlspecialchars(setting('contact_email')) ?></p>
      <p>📞 <?= htmlspecialchars(setting('contact_phone')) ?></p>
      <p>📍 <?= htmlspecialchars(setting('contact_address')) ?></p>
    </div>
  </div>
  <div class="container footer-bottom">
    <p>&copy; <?= date('Y') ?> <?= $lang==='fa'?'راهام مهاجرت — تمام حقوق محفوظ است':'Raham Immigration — All rights reserved' ?></p>
    <a href="<?= base_url('admin/login.php') ?>" style="color:var(--slate-dark);font-size:0.8rem"><?= $lang==='fa'?'پنل مدیریت':'Admin' ?></a>
  </div>
</footer>
<script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
