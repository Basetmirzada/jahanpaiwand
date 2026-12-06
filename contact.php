<?php
require_once 'includes/db.php';
require_once 'includes/lang.php';

// Load active countries for the dropdown
$countryOptions = $pdo->query("SELECT name_en, name_fa FROM countries WHERE active=1 ORDER BY name_en")->fetchAll();

// Working hours from settings (dynamic)
$hoursWd  = setting('working_hours_wd');
$hoursSat = setting('working_hours_sat');

$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection
    csrf_verify();

    // Rate limiting: max 3 submissions per 5 minutes
    if (!rate_limit_check('contact', 3, 300)) {
        $error = $lang === 'fa'
            ? 'شما بیش از حد درخواست ارسال کرده‌اید. لطفاً ۵ دقیقه بعد تلاش کنید.'
            : 'Too many requests. Please try again in 5 minutes.';
    } else {
        $name    = trim($_POST['name']    ?? '');
        $email   = trim($_POST['email']   ?? '');
        $phone   = trim($_POST['phone']   ?? '');
        $country = trim($_POST['country'] ?? '');
        $message = trim($_POST['message'] ?? '');

        // Honeypot check (spam prevention)
        if (!empty($_POST['website']) || !empty($_POST['fax'])) {
            // Silent rejection — looks like a bot
            $success = $lang === 'fa'
                ? 'پیام شما با موفقیت ارسال شد. به زودی با شما تماس می‌گیریم.'
                : 'Your message was sent successfully. We will contact you soon.';
        } elseif (($name && $email && $message) && (($_POST['consent'] ?? '') !== '1')) {
            $error = $lang === 'fa'
                ? 'لطفاً رضایت خود را برای استفاده از اطلاعات تماس تأیید کنید.'
                : 'Please confirm consent before submitting your contact details.';
        } elseif ($name && $email && $message) {
            if (validate_email($email)) {
                // Validate message length
                if (mb_strlen($message) > 5000) {
                    $error = $lang === 'fa'
                        ? 'پیام شما بسیار طولانی است. حداکثر ۵۰۰۰ کاراکتر.'
                        : 'Your message is too long. Maximum 5000 characters.';
                } else {
                    $pdo->prepare("INSERT INTO contacts (name,email,phone,country,message) VALUES (?,?,?,?,?)")
                        ->execute([sanitize_input($name, 150), $email, sanitize_input($phone, 50), sanitize_input($country, 100), sanitize_input($message, 5000)]);
                    // Clear POST data after successful submit
                    $name = $email = $phone = $country = $message = '';
                    $success = $lang === 'fa'
                        ? 'پیام شما با موفقیت ارسال شد. به زودی با شما تماس می‌گیریم.'
                        : 'Your message was sent successfully. We will contact you soon.';

                    // Optional: send email notification to admin
                    $adminEmail = setting('contact_email');
                    if ($adminEmail && filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
                        $subject = 'New contact form submission from ' . $name;
                        $body = "Name: $name\nEmail: $email\nPhone: $phone\nCountry: $country\n\nMessage:\n$message";
                        @mail($adminEmail, $subject, $body, "From: $email");
                    }
                }
            } else {
                $error = $lang === 'fa' ? 'آدرس ایمیل معتبر نیست.' : 'Invalid email address.';
            }
        } else {
            $error = $lang === 'fa'
                ? 'لطفاً نام، ایمیل و پیام را وارد کنید.'
                : 'Please fill in your name, email, and message.';
        }
    }
}
include 'includes/header.php';
?>

<!-- PAGE HERO -->
<section class="page-hero" style="position:relative;overflow:hidden">
  <!-- Boarding pass + destination pin decorations -->
  <div class="imm-float imm-boarding" style="position:absolute;top:22%;right:7%;opacity:.18" aria-hidden="true"></div>
  <div class="imm-float imm-pin"      style="position:absolute;bottom:25%;left:8%;opacity:.5"  aria-hidden="true"></div>
  <div class="imm-float imm-pin"      style="position:absolute;top:35%;right:20%;opacity:.4"   aria-hidden="true"></div>
  <div class="page-hero-inner">
    <div class="hero-eyebrow"><?= $lang==='fa' ? 'تماس با ما' : 'Contact Us' ?></div>
    <h1><?= $lang==='fa' ? 'با ما در تماس باشید' : 'Get In Touch' ?></h1>
    <p><?= $lang==='fa' ? 'تیم ما آماده پاسخگویی به سوالات شماست' : 'Our team is ready to answer your questions' ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">

      <!-- ── CONTACT FORM ── -->
      <div class="form-card reveal-left">
        <h3><?= $lang==='fa' ? 'فرم تماس' : 'Contact Form' ?></h3>

        <?php if ($success): ?>
        <div class="alert alert-success" role="alert" aria-live="polite">
          ✅ <?= htmlspecialchars($success) ?>
        </div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-error" role="alert" aria-live="polite">
          <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" novalidate>
          <?= csrf_field() ?>
          <!-- Honeypot fields (hidden from humans) -->
          <div style="position:absolute;left:-9999px" aria-hidden="true">
            <label for="website">Website</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
            <label for="fax">Fax</label>
            <input type="text" id="fax" name="fax" tabindex="-1" autocomplete="off">
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="cf_name"><?= $lang==='fa' ? 'نام کامل *' : 'Full Name *' ?></label>
              <input type="text" id="cf_name" name="name" required
                     autocomplete="name"
                     placeholder="<?= $lang==='fa' ? 'نام و نام خانوادگی' : 'Your full name' ?>"
                     value="<?= htmlspecialchars($name ?? '') ?>"
                     maxlength="150">
            </div>
            <div class="form-group">
              <label for="cf_email"><?= $lang==='fa' ? 'ایمیل *' : 'Email Address *' ?></label>
              <input type="email" id="cf_email" name="email" required
                     autocomplete="email"
                     placeholder="<?= $lang==='fa' ? 'your@email.com' : 'your@email.com' ?>"
                     value="<?= htmlspecialchars($email ?? '') ?>"
                     maxlength="254">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="cf_phone"><?= $lang==='fa' ? 'شماره تلفن' : 'Phone Number' ?></label>
              <input type="tel" id="cf_phone" name="phone"
                     autocomplete="tel"
                     placeholder="<?= $lang==='fa' ? '+98 ...' : '+43 ...' ?>"
                     value="<?= htmlspecialchars($phone ?? '') ?>"
                     maxlength="50">
            </div>
            <div class="form-group">
              <label for="cf_country"><?= $lang==='fa' ? 'کشور مقصد' : 'Destination Country' ?></label>
              <select id="cf_country" name="country">
                <option value=""><?= $lang==='fa' ? 'انتخاب کنید...' : 'Select a country...' ?></option>
                <?php foreach ($countryOptions as $co): ?>
                <option value="<?= htmlspecialchars($co['name_en']) ?>"
                        <?= ($country ?? '') === $co['name_en'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($lang==='fa' ? $co['name_fa'] : $co['name_en']) ?>
                </option>
                <?php endforeach; ?>
                <option value="Other" <?= ($country ?? '') === 'Other' ? 'selected' : '' ?>>
                  <?= $lang==='fa' ? 'کشور دیگر' : 'Other Country' ?>
                </option>
              </select>
            </div>
          </div>
          <div class="form-group">
            <label for="cf_message"><?= $lang==='fa' ? 'پیام *' : 'Your Message *' ?></label>
            <textarea id="cf_message" name="message" required
                      maxlength="5000"
                      placeholder="<?= $lang==='fa' ? 'چگونه می‌توانیم کمک کنیم؟' : 'How can we help you?' ?>"><?= htmlspecialchars($message ?? '') ?></textarea>
          </div>
          <div class="form-group">
            <label style="display:flex;align-items:flex-start;gap:10px;font-weight:600">
              <input type="checkbox" name="consent" value="1" required style="width:auto;margin-top:.35rem">
              <span><?= $lang==='fa'
                ? 'رضایت می‌دهم که جهان پیوند از اطلاعات تماس و پیام این فرم برای پاسخ‌گویی استفاده کند.'
                : 'I consent to JahanPaiwand using these contact details and message to respond to my request.' ?></span>
            </label>
          </div>
          <button type="submit" class="btn btn-danger w-full">
            <?= $lang==='fa' ? '📨 ارسال پیام' : '📨 Send Message' ?>
          </button>
        </form>
      </div>

      <!-- ── CONTACT INFO ── -->
      <div class="contact-info-card reveal-right">
        <h3><?= $lang==='fa' ? 'اطلاعات تماس' : 'Contact Information' ?></h3>

        <?php if (setting('contact_email')): ?>
        <div class="contact-info-item">
          <div class="contact-info-icon" aria-hidden="true">📧</div>
          <div>
            <h4><?= $lang==='fa' ? 'ایمیل' : 'Email' ?></h4>
            <p><a href="mailto:<?= htmlspecialchars(setting('contact_email')) ?>"
                  style="color:var(--white);text-decoration:underline;text-underline-offset:3px;opacity:.85">
              <?= htmlspecialchars(setting('contact_email')) ?></a></p>
          </div>
        </div>
        <?php endif; ?>

        <?php if (setting('contact_phone')): ?>
        <div class="contact-info-item">
          <div class="contact-info-icon" aria-hidden="true">📞</div>
          <div>
            <h4><?= $lang==='fa' ? 'تلفن' : 'Phone' ?></h4>
            <p><a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', setting('contact_phone'))) ?>"
                  style="color:var(--white)">
              <?= htmlspecialchars(setting('contact_phone')) ?></a></p>
          </div>
        </div>
        <?php endif; ?>

        <?php if (setting('contact_address')): ?>
        <div class="contact-info-item">
          <div class="contact-info-icon" aria-hidden="true">📍</div>
          <div>
            <h4><?= $lang==='fa' ? 'آدرس' : 'Address' ?></h4>
            <p><?= htmlspecialchars(setting('contact_address')) ?></p>
          </div>
        </div>
        <?php endif; ?>

        <!-- Dynamic working hours -->
        <?php if ($hoursWd): ?>
        <div style="margin-top:28px;padding-top:24px;border-top:1px solid rgba(255,255,255,.10)">
          <h4 style="color:rgba(255,255,255,.6);margin-bottom:12px;font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1.2px">
            <?= $lang==='fa' ? 'ساعات کاری' : 'Working Hours' ?>
          </h4>
          <p style="color:var(--slate);font-size:.875rem;margin-bottom:6px">
            <?= htmlspecialchars($hoursWd) ?>
          </p>
          <?php if ($hoursSat): ?>
          <p style="color:var(--slate);font-size:.875rem">
            <?= htmlspecialchars($hoursSat) ?>
          </p>
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- CTA button -->
        <div style="margin-top:28px">
          <a href="<?= base_url('services.php') ?>" class="btn btn-primary w-full" style="text-align:center">
            <?= $lang==='fa' ? 'مشاهده خدمات ما' : 'View Our Services' ?>
          </a>
        </div>
      </div>

    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
