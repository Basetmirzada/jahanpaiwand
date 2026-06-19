<?php
session_start();
require_once 'includes/db.php';
require_once 'includes/lang.php';

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && $email && $message) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $pdo->prepare("INSERT INTO contacts (name,email,phone,country,message) VALUES (?,?,?,?,?)")
                ->execute([$name,$email,$phone,$country,$message]);
            $success = $lang==='fa'
                ? 'پیام شما با موفقیت ارسال شد. به زودی با شما تماس می‌گیریم.'
                : 'Your message was sent successfully. We will contact you soon.';
        } else {
            $error = $lang==='fa' ? 'آدرس ایمیل معتبر نیست.' : 'Invalid email address.';
        }
    } else {
        $error = $lang==='fa' ? 'لطفاً تمام فیلدهای ضروری را پر کنید.' : 'Please fill in all required fields.';
    }
}
include 'includes/header.php';
?>

<section class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang==='fa'?'تماس':'Contact' ?></div>
    <h1><?= $lang==='fa'?'با ما در تماس باشید':'Get In Touch' ?></h1>
    <p><?= $lang==='fa'?'تیم ما آماده پاسخگویی به سوالات شماست':'Our team is ready to answer your questions' ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">

      <!-- FORM -->
      <div class="form-card fade-in">
        <h3><?= $lang==='fa'?'فرم تماس':'Contact Form' ?></h3>
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
        <form method="POST">
          <div class="form-row">
            <div class="form-group">
              <label><?= $lang==='fa'?'نام کامل *':'Full Name *' ?></label>
              <input type="text" name="name" required value="<?= htmlspecialchars($_POST['name']??'') ?>">
            </div>
            <div class="form-group">
              <label><?= $lang==='fa'?'ایمیل *':'Email *' ?></label>
              <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email']??'') ?>">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label><?= $lang==='fa'?'شماره تلفن':'Phone Number' ?></label>
              <input type="tel" name="phone" value="<?= htmlspecialchars($_POST['phone']??'') ?>">
            </div>
            <div class="form-group">
              <label><?= $lang==='fa'?'کشور مقصد':'Destination Country' ?></label>
              <select name="country">
                <option value=""><?= $lang==='fa'?'انتخاب کنید':'Select...' ?></option>
                <option value="Austria"  <?= ($_POST['country']??'')==='Austria'  ?'selected':'' ?>><?= $lang==='fa'?'اتریش':'Austria' ?></option>
                <option value="Germany"  <?= ($_POST['country']??'')==='Germany'  ?'selected':'' ?>><?= $lang==='fa'?'آلمان':'Germany' ?></option>
                <option value="Turkey"   <?= ($_POST['country']??'')==='Turkey'   ?'selected':'' ?>><?= $lang==='fa'?'ترکیه':'Turkey' ?></option>
                <option value="Other"    <?= ($_POST['country']??'')==='Other'    ?'selected':'' ?>><?= $lang==='fa'?'سایر':'Other' ?></option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label><?= $lang==='fa'?'پیام *':'Message *' ?></label>
            <textarea name="message" required><?= htmlspecialchars($_POST['message']??'') ?></textarea>
          </div>
          <button type="submit" class="btn btn-flare" style="width:100%"><?= $lang==='fa'?'ارسال پیام':'Send Message' ?></button>
        </form>
      </div>

      <!-- INFO -->
      <div class="contact-info-card fade-in fade-in-delay-1">
        <h3><?= $lang==='fa'?'اطلاعات تماس':'Contact Information' ?></h3>
        <div class="contact-info-item">
          <div class="contact-info-icon">📧</div>
          <div><h4><?= $lang==='fa'?'ایمیل':'Email' ?></h4><p><?= htmlspecialchars(setting('contact_email')) ?></p></div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon">📞</div>
          <div><h4><?= $lang==='fa'?'تلفن':'Phone' ?></h4><p><?= htmlspecialchars(setting('contact_phone')) ?></p></div>
        </div>
        <div class="contact-info-item">
          <div class="contact-info-icon">📍</div>
          <div><h4><?= $lang==='fa'?'آدرس':'Address' ?></h4><p><?= htmlspecialchars(setting('contact_address')) ?></p></div>
        </div>
        <div style="margin-top:36px;padding-top:28px;border-top:1px solid rgba(255,255,255,0.1)">
          <h4 style="color:var(--chalk);margin-bottom:14px;font-size:0.95rem"><?= $lang==='fa'?'ساعات کاری':'Working Hours' ?></h4>
          <p style="color:var(--slate);font-size:0.9rem"><?= $lang==='fa'?'شنبه تا پنجشنبه: ۸ صبح – ۶ عصر':'Mon – Fri: 8:00 AM – 6:00 PM' ?></p>
          <p style="color:var(--slate);font-size:0.9rem;margin-top:6px"><?= $lang==='fa'?'جمعه: ۹ صبح – ۱ ظهر':'Saturday: 9:00 AM – 1:00 PM' ?></p>
        </div>
        <div style="margin-top:28px">
          <a href="<?= base_url('services.php') ?>" class="btn btn-royal" style="width:100%;text-align:center"><?= $lang==='fa'?'مشاهده خدمات':'View Services' ?></a>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
