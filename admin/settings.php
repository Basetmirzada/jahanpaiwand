<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

$uploadDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR;

$success = $error = '';

/* ═══════════════════════════════════════════════════════
   POST HANDLER
═══════════════════════════════════════════════════════ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF Protection
    csrf_verify();

    $action = $_POST['action'] ?? 'save_settings';

    /* ── DELETE a logo ── */
    if ($action === 'delete_logo') {
        $key = $_POST['logo_key'] ?? '';
        $allowedKeys = ['site_logo','logo_white','logo_footer','logo_mobile','logo_admin','favicon',
                        'hero_bg','hero_image','hero_image_mobile','about_image','seo_og_image'];
        if (in_array($key, $allowedKeys)) {
            $stmt = $pdo->prepare("SELECT value_en FROM settings WHERE setting_key=?");
            $stmt->execute([$key]);
            $old = $stmt->fetchColumn();
            secure_delete_upload($old, $uploadDir);
            $pdo->prepare("INSERT INTO settings (setting_key,value_en,value_fa) VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE value_en='', value_fa=''")->execute([$key,'','']);
        }
        header('Location: ' . base_url('admin/settings.php?saved=1')); exit;
    }

    /* ── SAVE SETTINGS ── */
    if ($action === 'save_settings') {
        // Text settings
        if (!empty($_POST['settings'])) {
            foreach ($_POST['settings'] as $key => $vals) {
                $pdo->prepare("INSERT INTO settings (setting_key,value_en,value_fa) VALUES (?,?,?)
                    ON DUPLICATE KEY UPDATE value_en=VALUES(value_en), value_fa=VALUES(value_fa)")
                    ->execute([$key, $vals['en'] ?? '', $vals['fa'] ?? '']);
            }
        }

        // Image/logo uploads using centralized secure_upload
        $imageKeys = ['site_logo','logo_white','logo_footer','logo_mobile','logo_admin','favicon',
                      'hero_bg','hero_image','hero_image_mobile','about_image','seo_og_image'];
        foreach ($imageKeys as $key) {
            if (!empty($_FILES[$key]['name'])) {
                $result = secure_upload($_FILES[$key], $key, $uploadDir);
                if (is_array($result) && isset($result['error'])) {
                    $error = $result['error']; break;
                }
                $filename = $result;
                // Delete old file
                $stmt = $pdo->prepare("SELECT value_en FROM settings WHERE setting_key=?");
                $stmt->execute([$key]);
                secure_delete_upload($stmt->fetchColumn(), $uploadDir);
                $pdo->prepare("INSERT INTO settings (setting_key,value_en,value_fa) VALUES (?,?,?)
                    ON DUPLICATE KEY UPDATE value_en=VALUES(value_en), value_fa=VALUES(value_fa)")
                    ->execute([$key, $filename, $filename]);
            }
        }
        if (!$error) { header('Location: ' . base_url('admin/settings.php?saved=1')); exit; }
    }
}

/* ── Load all settings ── */
$rows = $pdo->query("SELECT * FROM settings ORDER BY setting_key")->fetchAll();
$S = [];
foreach ($rows as $r) $S[$r['setting_key']] = $r;

function sv($S, $key, $lang = 'en') {
    return $S[$key]['value_' . $lang] ?? $S[$key]['value_en'] ?? '';
}
function imgPreview($S, $key, $uploadDir, $baseUrl) {
    $val = $S[$key]['value_en'] ?? '';
    if (!$val || !file_exists($uploadDir . $val)) return null;
    return $baseUrl . $val;
}

include 'includes/admin_header.php';
?>

<?php if (isset($_GET['saved'])): ?>
<div class="alert alert-success" style="margin-bottom:20px">✅ Settings saved successfully.</div>
<?php endif; ?>
<?php if ($error): ?>
<div class="alert alert-error" style="margin-bottom:20px"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
<?= csrf_field() ?>
<input type="hidden" name="action" value="save_settings">

<!-- ═══════════════════════════════════════════════════════
     SECTION: BRANDING & LOGOS
═══════════════════════════════════════════════════════ -->
<div class="settings-section">
  <div class="settings-section-title">🎨 Branding & Logo Management</div>

  <!-- SITE LOGO (Primary) -->
  <div class="settings-row">
    <div class="settings-label">
      <strong>Site Logo (Primary)</strong>
      <span>Main logo in header and admin panel</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">📐 Recommended: 220×60 px</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'site_logo', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image">
        <img src="<?= htmlspecialchars($img) ?>" alt="Site Logo" style="max-height:60px;mix-blend-mode:multiply;background:#f5f7ff;padding:8px;border-radius:8px">
        <span class="current-label"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="site_logo">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete this logo?')" style="margin-left:8px">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="site_logo" accept="image/*" class="file-input">
      <span class="file-hint">PNG with transparent background recommended. Max 2 MB. SVG, PNG, WEBP supported.</span>
    </div>
  </div>

  <!-- WHITE LOGO -->
  <div class="settings-row">
    <div class="settings-label">
      <strong>White Logo (Inverted)</strong>
      <span>For dark header/footer backgrounds</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">📐 Recommended: 220×60 px</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'logo_white', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image" style="background:#0A0B3D">
        <img src="<?= htmlspecialchars($img) ?>" alt="White Logo" style="max-height:60px;padding:8px;border-radius:8px">
        <span class="current-label" style="color:#fff"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="logo_white">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="logo_white" accept="image/*" class="file-input">
      <span class="file-hint">Use white/light color logo for dark backgrounds. SVG or PNG with transparency.</span>
    </div>
  </div>

  <!-- FOOTER LOGO -->
  <div class="settings-row">
    <div class="settings-label">
      <strong>Footer Logo</strong>
      <span>Shown in site footer</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">📐 Recommended: 180×50 px</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'logo_footer', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image" style="background:#0A0B3D">
        <img src="<?= htmlspecialchars($img) ?>" alt="Footer Logo" style="max-height:50px;padding:8px;border-radius:8px">
        <span class="current-label" style="color:#fff"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="logo_footer">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="logo_footer" accept="image/*" class="file-input">
      <span class="file-hint">Optional. If not set, falls back to site_logo.</span>
    </div>
  </div>

  <!-- MOBILE LOGO -->
  <div class="settings-row">
    <div class="settings-label">
      <strong>Mobile Logo (Optional)</strong>
      <span>Compact logo for mobile header</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">📐 Recommended: 140×40 px</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'logo_mobile', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image">
        <img src="<?= htmlspecialchars($img) ?>" alt="Mobile Logo" style="max-height:40px;mix-blend-mode:multiply;background:#f5f7ff;padding:6px;border-radius:6px">
        <span class="current-label"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="logo_mobile">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="logo_mobile" accept="image/*" class="file-input">
      <span class="file-hint">Optional. Smaller logo for mobile screens.</span>
    </div>
  </div>

  <!-- ADMIN LOGO -->
  <div class="settings-row">
    <div class="settings-label">
      <strong>Admin Panel Logo</strong>
      <span>Logo shown in admin sidebar</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">📐 Recommended: 180×50 px</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'logo_admin', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image" style="background:#0A0B3D">
        <img src="<?= htmlspecialchars($img) ?>" alt="Admin Logo" style="max-height:50px;padding:8px;border-radius:8px">
        <span class="current-label" style="color:#fff"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="logo_admin">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="logo_admin" accept="image/*" class="file-input">
      <span class="file-hint">Optional. If not set, uses site_logo.</span>
    </div>
  </div>

  <!-- FAVICON -->
  <div class="settings-row">
    <div class="settings-label">
      <strong>Favicon</strong>
      <span>Browser tab icon</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">📐 Recommended: 512×512 px (square)</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'favicon', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image">
        <img src="<?= htmlspecialchars($img) ?>" alt="Favicon" style="max-height:48px;border:2px solid var(--border);border-radius:8px">
        <span class="current-label"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="favicon">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="favicon" accept="image/*" class="file-input">
      <span class="file-hint">PNG or ICO. Recommended size: 512×512 px (will be resized by browser).</span>
    </div>
  </div>

  <!-- SITE TITLE -->
  <div class="settings-row">
    <div class="settings-label">
      <strong>Site Name / Title</strong>
      <span>Shown in browser tab, footer, and SEO</span>
    </div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group">
          <label>English</label>
          <input type="text" name="settings[site_title][en]" value="<?= htmlspecialchars(sv($S,'site_title')) ?>">
        </div>
        <div class="form-group">
          <label>فارسی</label>
          <input type="text" name="settings[site_title][fa]" value="<?= htmlspecialchars(sv($S,'site_title','fa')) ?>" dir="rtl">
        </div>
      </div>
    </div>
  </div>

</div>

<!-- ═══════════════════════════════════════════════════════
     SECTION: HERO
═══════════════════════════════════════════════════════ -->
<div class="settings-section">
  <div class="settings-section-title">🏠 Hero Section (Home Page)</div>

  <div class="settings-row">
    <div class="settings-label">
      <strong>Hero Background Image</strong>
      <span>Full-width background image behind hero text</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">Recommended: 1920 × 900 px · 16:7.5</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'hero_bg', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image">
        <img src="<?= htmlspecialchars($img) ?>" alt="Hero BG" style="max-height:80px;border-radius:8px;object-fit:cover;width:160px">
        <span class="current-label"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="hero_bg">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="hero_bg" accept="image/*" class="file-input">
      <span class="file-hint">JPG or WEBP for best performance. Max 2 MB.</span>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label">
      <strong>Hero Feature Image</strong>
      <span>Desktop image shown alongside the homepage headline</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">Recommended: 1200 × 1000 px · 6:5</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'hero_image', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image">
        <img src="<?= htmlspecialchars($img) ?>" alt="Hero Image" style="max-height:80px;border-radius:8px;object-fit:cover;width:120px">
        <span class="current-label"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="hero_image">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp" class="file-input">
      <span class="file-hint">JPG, PNG or WEBP; recommended max 2 MB (server limit 5 MB). Add descriptive alt text below.</span>
      <div class="bilingual-inputs">
        <div class="form-group"><label>Alt text (English)</label><input type="text" name="settings[hero_image_alt][en]" value="<?= htmlspecialchars(sv($S,'hero_image_alt')) ?>" maxlength="250"></div>
        <div class="form-group"><label>متن جایگزین (دری/فارسی)</label><input type="text" name="settings[hero_image_alt][fa]" value="<?= htmlspecialchars(sv($S,'hero_image_alt','fa')) ?>" maxlength="250" dir="rtl"></div>
      </div>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label">
      <strong>Hero Mobile Image</strong>
      <span>Optional portrait crop for smaller screens</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">Recommended: 750 × 1000 px · 3:4</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'hero_image_mobile', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image">
        <img src="<?= htmlspecialchars($img) ?>" alt="Hero mobile image preview" style="max-height:100px;border-radius:8px;object-fit:cover;width:76px">
        <span class="current-label"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="hero_image_mobile">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Remove the mobile hero image?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="hero_image_mobile" accept="image/jpeg,image/png,image/webp" class="file-input">
      <span class="file-hint">JPG, PNG or WEBP; recommended max 2 MB (server limit 5 MB). Displayed below 768 px; uses the desktop image alt text.</span>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label"><strong>Hero Title</strong><span>Main headline on homepage</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><input type="text" name="settings[hero_title][en]" value="<?= htmlspecialchars(sv($S,'hero_title')) ?>"></div>
        <div class="form-group"><label>فارسی</label><input type="text" name="settings[hero_title][fa]" value="<?= htmlspecialchars(sv($S,'hero_title','fa')) ?>" dir="rtl"></div>
      </div>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label"><strong>Hero Subtitle</strong><span>Sub-headline below the main title</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><input type="text" name="settings[hero_subtitle][en]" value="<?= htmlspecialchars(sv($S,'hero_subtitle')) ?>"></div>
        <div class="form-group"><label>فارسی</label><input type="text" name="settings[hero_subtitle][fa]" value="<?= htmlspecialchars(sv($S,'hero_subtitle','fa')) ?>" dir="rtl"></div>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     SECTION: ABOUT
═══════════════════════════════════════════════════════ -->
<div class="settings-section">
  <div class="settings-section-title">ℹ️ About Section</div>

  <div class="settings-row">
    <div class="settings-label">
      <strong>About Image</strong>
      <span>Visual shown on the About page</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">Recommended: 1200 × 900 px · 4:3</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'about_image', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image">
        <img src="<?= htmlspecialchars($img) ?>" alt="About" style="max-height:80px;border-radius:8px;object-fit:cover;width:120px">
        <span class="current-label"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="about_image">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="about_image" accept="image/*" class="file-input">
      <span class="file-hint">JPG, PNG or WEBP. Max 2 MB.</span>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label"><strong>Mission Statement</strong><span>Main paragraph on About page</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><textarea name="settings[about_mission][en]"><?= htmlspecialchars(sv($S,'about_mission')) ?></textarea></div>
        <div class="form-group"><label>فارسی</label><textarea name="settings[about_mission][fa]" dir="rtl"><?= htmlspecialchars(sv($S,'about_mission','fa')) ?></textarea></div>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     SECTION: CONTACT
═══════════════════════════════════════════════════════ -->
<div class="settings-section">
  <div class="settings-section-title">📞 Contact Information</div>

  <div class="settings-row">
    <div class="settings-label"><strong>Email Address</strong><span>Main contact email</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English / Value</label><input type="email" name="settings[contact_email][en]" value="<?= htmlspecialchars(sv($S,'contact_email')) ?>"></div>
        <div class="form-group"><label>فارسی (optional)</label><input type="text" name="settings[contact_email][fa]" value="<?= htmlspecialchars(sv($S,'contact_email','fa')) ?>" dir="rtl"></div>
      </div>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label"><strong>Phone Number</strong><span>Main contact phone</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English / Value</label><input type="text" name="settings[contact_phone][en]" value="<?= htmlspecialchars(sv($S,'contact_phone')) ?>"></div>
        <div class="form-group"><label>فارسی (optional)</label><input type="text" name="settings[contact_phone][fa]" value="<?= htmlspecialchars(sv($S,'contact_phone','fa')) ?>" dir="rtl"></div>
      </div>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label"><strong>Office Address</strong><span>Physical office location</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><input type="text" name="settings[contact_address][en]" value="<?= htmlspecialchars(sv($S,'contact_address')) ?>"></div>
        <div class="form-group"><label>فارسی</label><input type="text" name="settings[contact_address][fa]" value="<?= htmlspecialchars(sv($S,'contact_address','fa')) ?>" dir="rtl"></div>
      </div>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label"><strong>Working Hours (Weekdays)</strong><span>Mon–Fri or Sat–Thu</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><input type="text" name="settings[working_hours_wd][en]" value="<?= htmlspecialchars(sv($S,'working_hours_wd')) ?>"></div>
        <div class="form-group"><label>فارسی</label><input type="text" name="settings[working_hours_wd][fa]" value="<?= htmlspecialchars(sv($S,'working_hours_wd','fa')) ?>" dir="rtl"></div>
      </div>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label"><strong>Working Hours (Weekend)</strong><span>Saturday hours or leave blank</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><input type="text" name="settings[working_hours_sat][en]" value="<?= htmlspecialchars(sv($S,'working_hours_sat')) ?>"></div>
        <div class="form-group"><label>فارسی</label><input type="text" name="settings[working_hours_sat][fa]" value="<?= htmlspecialchars(sv($S,'working_hours_sat','fa')) ?>" dir="rtl"></div>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     SECTION: SOCIAL MEDIA
═══════════════════════════════════════════════════════ -->
<div class="settings-section">
  <div class="settings-section-title">📱 Social Media Links</div>
  <?php
  $socials = [
    'social_facebook'  => ['Facebook',  'https://facebook.com/jahanpaiwand'],
    'social_instagram' => ['Instagram', 'https://instagram.com/jahanpaiwand'],
    'social_twitter'   => ['Twitter/X', 'https://twitter.com/jahanpaiwand'],
    'social_linkedin'  => ['LinkedIn',  'https://linkedin.com/company/jahanpaiwand'],
    'social_whatsapp'  => ['WhatsApp',  '+43123456789'],
    'social_telegram'  => ['Telegram',  'https://t.me/jahanpaiwand'],
  ];
  foreach ($socials as $key => [$label, $placeholder]):
  ?>
  <div class="settings-row">
    <div class="settings-label"><strong><?= $label ?></strong><span>Full URL or username</span></div>
    <div class="settings-control">
      <input type="text" name="settings[<?= $key ?>][en]" value="<?= htmlspecialchars(sv($S,$key)) ?>" placeholder="<?= htmlspecialchars($placeholder) ?>">
    </div>
  </div>
  <?php endforeach; ?>
</div>

<!-- ═══════════════════════════════════════════════════════
     SECTION: FOOTER
═══════════════════════════════════════════════════════ -->
<div class="settings-section">
  <div class="settings-section-title">🦶 Footer Content</div>

  <div class="settings-row">
    <div class="settings-label"><strong>Footer Tagline</strong><span>Short description under footer logo</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><textarea name="settings[footer_tagline][en]"><?= htmlspecialchars(sv($S,'footer_tagline')) ?></textarea></div>
        <div class="form-group"><label>فارسی</label><textarea name="settings[footer_tagline][fa]" dir="rtl"><?= htmlspecialchars(sv($S,'footer_tagline','fa')) ?></textarea></div>
      </div>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label"><strong>Copyright Text</strong><span>Shown at bottom of footer</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><input type="text" name="settings[footer_copyright][en]" value="<?= htmlspecialchars(sv($S,'footer_copyright')) ?>"></div>
        <div class="form-group"><label>فارسی</label><input type="text" name="settings[footer_copyright][fa]" value="<?= htmlspecialchars(sv($S,'footer_copyright','fa')) ?>" dir="rtl"></div>
      </div>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     SECTION: SEO
═══════════════════════════════════════════════════════ -->
<div class="settings-section">
  <div class="settings-section-title">🔍 SEO & Open Graph</div>

  <div class="settings-row">
    <div class="settings-label"><strong>Meta Description</strong><span>Shown in Google search results (max 160 chars)</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><textarea name="settings[seo_description][en]"><?= htmlspecialchars(sv($S,'seo_description')) ?></textarea></div>
        <div class="form-group"><label>فارسی</label><textarea name="settings[seo_description][fa]" dir="rtl"><?= htmlspecialchars(sv($S,'seo_description','fa')) ?></textarea></div>
      </div>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label"><strong>Meta Keywords</strong><span>Comma-separated keywords</span></div>
    <div class="settings-control">
      <div class="bilingual-inputs">
        <div class="form-group"><label>English</label><input type="text" name="settings[seo_keywords][en]" value="<?= htmlspecialchars(sv($S,'seo_keywords')) ?>"></div>
        <div class="form-group"><label>فارسی</label><input type="text" name="settings[seo_keywords][fa]" value="<?= htmlspecialchars(sv($S,'seo_keywords','fa')) ?>" dir="rtl"></div>
      </div>
    </div>
  </div>

  <div class="settings-row">
    <div class="settings-label">
      <strong>Open Graph Image</strong>
      <span>Image shown when sharing on social media</span>
      <span style="display:block;margin-top:4px;color:var(--blue);font-weight:600;font-size:.8rem">Recommended: 1200 × 630 px · 1.91:1</span>
    </div>
    <div class="settings-control">
      <?php $img = imgPreview($S, 'seo_og_image', $uploadDir, base_url('uploads/')); if ($img): ?>
      <div class="current-image">
        <img src="<?= htmlspecialchars($img) ?>" alt="OG Image" style="max-height:80px;border-radius:8px;object-fit:cover;width:160px">
        <span class="current-label"><?= basename($img) ?></span>
        <form method="POST" style="display:inline;margin:0">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete_logo">
          <input type="hidden" name="logo_key" value="seo_og_image">
          <button type="submit" class="btn-sm btn-delete" onclick="return confirm('Delete?')">Remove</button>
        </form>
      </div>
      <?php endif; ?>
      <input type="file" name="seo_og_image" accept="image/*" class="file-input">
      <span class="file-hint">JPG or PNG, 1200×630 px. Max 2 MB.</span>
    </div>
  </div>
</div>

<!-- AI CONSULTANT -->
<div class="settings-section">
  <div class="settings-section-title">AI Consultant</div>
  <div class="settings-row">
    <div class="settings-label"><strong>Assistant Status</strong><span>Enable or disable website AI chat</span></div>
    <div class="settings-control">
      <select name="settings[ai_enabled][en]" style="max-width:260px">
        <option value="false" <?= sv($S,'ai_enabled') === 'false' ? 'selected' : '' ?>>Disabled</option>
        <option value="true" <?= sv($S,'ai_enabled') === 'true' ? 'selected' : '' ?>>Enabled</option>
      </select>
      <input type="hidden" name="settings[ai_enabled][fa]" value="<?= htmlspecialchars(sv($S,'ai_enabled','fa')) ?>">
    </div>
  </div>
  <div class="settings-row">
    <div class="settings-label"><strong>Provider</strong><span>Provider-independent adapter</span></div>
    <div class="settings-control">
      <select name="settings[ai_provider][en]" style="max-width:260px">
        <option value="groq" <?= sv($S,'ai_provider') === 'groq' ? 'selected' : '' ?>>Groq</option>
      </select>
      <input type="hidden" name="settings[ai_provider][fa]" value="groq">
    </div>
  </div>
  <div class="settings-row">
    <div class="settings-label"><strong>Model</strong><span>Must match an available provider model</span></div>
    <div class="settings-control">
      <input type="text" name="settings[ai_model][en]" value="<?= htmlspecialchars(sv($S,'ai_model') ?: 'llama-3.3-70b-versatile') ?>" maxlength="150">
      <input type="hidden" name="settings[ai_model][fa]" value="<?= htmlspecialchars(sv($S,'ai_model','fa') ?: 'llama-3.3-70b-versatile') ?>">
    </div>
  </div>
  <div class="settings-row">
    <div class="settings-label"><strong>Usage Limits</strong><span>Daily requests and per-IP window</span></div>
    <div class="settings-control form-row">
      <div class="form-group"><label>Daily limit per IP</label><input type="number" min="1" max="500" name="settings[ai_daily_limit][en]" value="<?= htmlspecialchars(sv($S,'ai_daily_limit') ?: '30') ?>"></div>
      <div class="form-group"><label>Requests per 5 minutes</label><input type="number" min="1" max="100" name="settings[ai_rate_limit_per_ip][en]" value="<?= htmlspecialchars(sv($S,'ai_rate_limit_per_ip') ?: '10') ?>"></div>
      <input type="hidden" name="settings[ai_daily_limit][fa]" value="<?= htmlspecialchars(sv($S,'ai_daily_limit','fa') ?: '30') ?>">
      <input type="hidden" name="settings[ai_rate_limit_per_ip][fa]" value="<?= htmlspecialchars(sv($S,'ai_rate_limit_per_ip','fa') ?: '10') ?>">
    </div>
  </div>
  <div class="settings-row">
    <div class="settings-label"><strong>Output Limit</strong><span>Maximum generated response tokens</span></div>
    <div class="settings-control">
      <input type="number" min="128" max="700" name="settings[ai_max_output_tokens][en]" value="<?= htmlspecialchars(sv($S,'ai_max_output_tokens') ?: '700') ?>" style="max-width:180px">
      <input type="hidden" name="settings[ai_max_output_tokens][fa]" value="<?= htmlspecialchars(sv($S,'ai_max_output_tokens','fa') ?: '700') ?>">
    </div>
  </div>
  <div class="settings-row">
    <div class="settings-label"><strong>API Credentials</strong><span>Never displayed by this page</span></div>
    <div class="settings-control">
      <span class="file-hint">Set GROQ_API_KEY in the server .env file. The key must never be entered into website content or this browser form.</span>
    </div>
  </div>
</div>

<!-- Save Button -->
<div style="padding:0 0 48px;display:flex;align-items:center;gap:16px">
  <button type="submit" class="btn-save" style="padding:14px 44px;font-size:1rem">
    💾 Save All Settings
  </button>
  <a href="<?= base_url('index.php') ?>" target="_blank" class="btn-sm btn-edit">
    🌐 Preview Site
  </a>
</div>

</form>

<!-- Logo Sizes Quick Reference Card -->
<div class="settings-section" style="margin-bottom:40px">
  <div class="settings-section-title">📏 Logo Size Reference Guide</div>
  <div style="padding:20px 24px">
    <table style="width:100%;border-collapse:collapse;font-size:.875rem">
      <thead>
        <tr style="background:var(--bg)">
          <th style="padding:10px 14px;text-align:left;color:var(--navy);font-weight:700;border-bottom:2px solid var(--border)">Logo Variant</th>
          <th style="padding:10px 14px;text-align:left;color:var(--navy);font-weight:700;border-bottom:2px solid var(--border)">Where Used</th>
          <th style="padding:10px 14px;text-align:left;color:var(--navy);font-weight:700;border-bottom:2px solid var(--border)">Recommended Size</th>
          <th style="padding:10px 14px;text-align:left;color:var(--navy);font-weight:700;border-bottom:2px solid var(--border)">Formats</th>
        </tr>
      </thead>
      <tbody>
        <tr><td style="padding:10px 14px;border-bottom:1px solid var(--border)"><strong>Site Logo (Primary)</strong></td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">Header, Admin login</td><td style="padding:10px 14px;border-bottom:1px solid var(--border);color:var(--blue);font-weight:600">220 × 60 px</td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">SVG, PNG, WEBP</td></tr>
        <tr style="background:var(--bg)"><td style="padding:10px 14px;border-bottom:1px solid var(--border)"><strong>White Logo</strong></td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">Dark header/footer</td><td style="padding:10px 14px;border-bottom:1px solid var(--border);color:var(--blue);font-weight:600">220 × 60 px</td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">SVG, PNG</td></tr>
        <tr><td style="padding:10px 14px;border-bottom:1px solid var(--border)"><strong>Footer Logo</strong></td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">Site footer</td><td style="padding:10px 14px;border-bottom:1px solid var(--border);color:var(--blue);font-weight:600">180 × 50 px</td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">SVG, PNG</td></tr>
        <tr style="background:var(--bg)"><td style="padding:10px 14px;border-bottom:1px solid var(--border)"><strong>Mobile Logo</strong></td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">Mobile header</td><td style="padding:10px 14px;border-bottom:1px solid var(--border);color:var(--blue);font-weight:600">140 × 40 px</td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">SVG, PNG</td></tr>
        <tr><td style="padding:10px 14px;border-bottom:1px solid var(--border)"><strong>Admin Logo</strong></td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">Admin sidebar</td><td style="padding:10px 14px;border-bottom:1px solid var(--border);color:var(--blue);font-weight:600">180 × 50 px</td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">SVG, PNG</td></tr>
        <tr style="background:var(--bg)"><td style="padding:10px 14px;border-bottom:1px solid var(--border)"><strong>Favicon</strong></td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">Browser tab</td><td style="padding:10px 14px;border-bottom:1px solid var(--border);color:var(--blue);font-weight:600">512 × 512 px</td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">PNG, ICO</td></tr>
        <tr><td style="padding:10px 14px;border-bottom:1px solid var(--border)"><strong>Hero Background</strong></td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">Homepage hero</td><td style="padding:10px 14px;border-bottom:1px solid var(--border);color:var(--blue);font-weight:600">1920 × 1080 px</td><td style="padding:10px 14px;border-bottom:1px solid var(--border)">JPG, WEBP</td></tr>
        <tr style="background:var(--bg)"><td style="padding:10px 14px"><strong>OG / Share Image</strong></td><td style="padding:10px 14px">Social media share</td><td style="padding:10px 14px;color:var(--blue);font-weight:600">1200 × 630 px</td><td style="padding:10px 14px">JPG, PNG</td></tr>
      </tbody>
    </table>
  </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
