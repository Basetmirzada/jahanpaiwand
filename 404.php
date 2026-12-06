<?php
http_response_code(404);
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/lang.php';
include __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-eyebrow">404</div>
    <h1><?= $lang === 'fa' ? 'صفحه پیدا نشد' : 'Page Not Found' ?></h1>
    <p><?= $lang === 'fa' ? 'این آدرس ممکن است تغییر کرده باشد.' : 'This address may have changed.' ?></p>
    <a class="btn btn-outline-chalk" href="<?= base_url('home') ?>"><?= $lang === 'fa' ? 'بازگشت به خانه' : 'Return Home' ?></a>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
