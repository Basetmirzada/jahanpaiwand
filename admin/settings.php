<?php
session_start();
require_once '../includes/db.php';
require_once 'includes/auth.php';

$uploadDir = dirname(__DIR__) . '/uploads/';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save text settings
    if (!empty($_POST['settings'])) {
        foreach ($_POST['settings'] as $key => $vals) {
            $pdo->prepare("INSERT INTO settings (setting_key,value_en,value_fa) VALUES (?,?,?)
                ON DUPLICATE KEY UPDATE value_en=VALUES(value_en), value_fa=VALUES(value_fa)")
                ->execute([$key, $vals['en'] ?? '', $vals['fa'] ?? '']);
        }
    }

    // Handle image uploads
    $imageKeys = ['site_logo','hero_bg','about_image'];
    foreach ($imageKeys as $key) {
        if (!empty($_FILES[$key]['name'])) {
            $file = $_FILES[$key];
            $allowed = ['image/jpeg','image/png','image/gif','image/webp','image/svg+xml'];
            if (!in_array($file['type'], $allowed)) {
                $error = "Invalid file type for $key."; continue;
            }
            if ($file['size'] > 5 * 1024 * 1024) {
                $error = "File too large for $key (max 5MB)."; continue;
            }
            $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = $key . '_' . time() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                // Delete old file
                $old = $pdo->prepare("SELECT value_en FROM settings WHERE setting_key=?");
                $old->execute([$key]);
                $oldFile = $old->fetchColumn();
                if ($oldFile && file_exists($uploadDir . $oldFile)) @unlink($uploadDir . $oldFile);

                $pdo->prepare("INSERT INTO settings (setting_key,value_en,value_fa) VALUES (?,?,?)
                    ON DUPLICATE KEY UPDATE value_en=VALUES(value_en), value_fa=VALUES(value_fa)")
                    ->execute([$key, $filename, $filename]);
            }
        }
    }

    if (!$error) {
        header('Location: '.base_url('admin/settings.php?saved=1')); exit;
    }
}

$rows = $pdo->query("SELECT * FROM settings ORDER BY setting_key")->fetchAll();
$settings = [];
foreach ($rows as $r) $settings[$r['setting_key']] = $r;

function sv($settings, $key, $lang='en') {
    return $settings[$key]['value_'.$lang] ?? $settings[$key]['value_en'] ?? '';
}

include 'includes/admin_header.php';
?>

<?php if (isset($_GET['saved'])): ?><div class="alert alert-success" style="margin-bottom:20px">✅ Settings saved successfully.</div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-error" style="margin-bottom:20px"><?= htmlspecialchars($error) ?></div><?php endif; ?>

<form method="POST" enctype="multipart/form-data">

  <!-- ===== BRANDING ===== -->
  <div class="settings-section">
    <div class="settings-section-title">🎨 Branding & Identity</div>

    <div class="settings-row">
      <div class="settings-label">
        <strong>Site Logo</strong>
        <span>Displayed in header, footer & admin</span>
      </div>
      <div class="settings-control">
        <?php $logo = sv($settings,'site_logo'); ?>
        <?php if ($logo): ?>
        <div class="current-image">
          <img src="<?= base_url('uploads/'.htmlspecialchars($logo)) ?>" alt="Current Logo" style="max-height:60px;mix-blend-mode:multiply;background:#f0f2f8;padding:8px;border-radius:8px">
          <span class="current-label">Current logo</span>
        </div>
        <?php endif; ?>
        <input type="file" name="site_logo" accept="image/*" class="file-input">
        <span class="file-hint">PNG with transparent background recommended. Max 5MB.</span>
      </div>
    </div>

    <div class="settings-row">
      <div class="settings-label">
        <strong>Site Name</strong>
        <span>Shown in browser tab & SEO</span>
      </div>
      <div class="settings-control">
        <div class="bilingual-inputs">
          <div class="form-group"><label>English</label><input type="text" name="settings[site_title][en]" value="<?= htmlspecialchars(sv($settings,'site_title')) ?>"></div>
          <div class="form-group"><label>فارسی</label><input type="text" name="settings[site_title][fa]" value="<?= htmlspecialchars(sv($settings,'site_title','fa')) ?>" dir="rtl"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== HERO SECTION ===== -->
  <div class="settings-section">
    <div class="settings-section-title">🏠 Hero Section (Home Page)</div>

    <div class="settings-row">
      <div class="settings-label">
        <strong>Hero Background Image</strong>
        <span>Full-width background behind the hero text</span>
      </div>
      <div class="settings-control">
        <?php $heroBg = sv($settings,'hero_bg'); ?>
        <?php if ($heroBg): ?>
        <div class="current-image">
          <img src="<?= base_url('uploads/'.htmlspecialchars($heroBg)) ?>" alt="Hero BG" style="max-height:80px;border-radius:8px;object-fit:cover;width:160px">
          <span class="current-label">Current background</span>
        </div>
        <?php endif; ?>
        <input type="file" name="hero_bg" accept="image/*" class="file-input">
        <span class="file-hint">Recommended: 1920×1080px. Max 5MB.</span>
      </div>
    </div>

    <div class="settings-row">
      <div class="settings-label"><strong>Hero Title</strong><span>Main headline</span></div>
      <div class="settings-control">
        <div class="bilingual-inputs">
          <div class="form-group"><label>English</label><input type="text" name="settings[hero_title][en]" value="<?= htmlspecialchars(sv($settings,'hero_title')) ?>"></div>
          <div class="form-group"><label>فارسی</label><input type="text" name="settings[hero_title][fa]" value="<?= htmlspecialchars(sv($settings,'hero_title','fa')) ?>" dir="rtl"></div>
        </div>
      </div>
    </div>

    <div class="settings-row">
      <div class="settings-label"><strong>Hero Subtitle</strong><span>Sub-headline below title</span></div>
      <div class="settings-control">
        <div class="bilingual-inputs">
          <div class="form-group"><label>English</label><input type="text" name="settings[hero_subtitle][en]" value="<?= htmlspecialchars(sv($settings,'hero_subtitle')) ?>"></div>
          <div class="form-group"><label>فارسی</label><input type="text" name="settings[hero_subtitle][fa]" value="<?= htmlspecialchars(sv($settings,'hero_subtitle','fa')) ?>" dir="rtl"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== ABOUT ===== -->
  <div class="settings-section">
    <div class="settings-section-title">ℹ️ About Section</div>

    <div class="settings-row">
      <div class="settings-label"><strong>About Image</strong><span>Visual shown on the About page</span></div>
      <div class="settings-control">
        <?php $aboutImg = sv($settings,'about_image'); ?>
        <?php if ($aboutImg): ?>
        <div class="current-image">
          <img src="<?= base_url('uploads/'.htmlspecialchars($aboutImg)) ?>" alt="About" style="max-height:80px;border-radius:8px;object-fit:cover;width:120px">
          <span class="current-label">Current image</span>
        </div>
        <?php endif; ?>
        <input type="file" name="about_image" accept="image/*" class="file-input">
        <span class="file-hint">Max 5MB.</span>
      </div>
    </div>

    <div class="settings-row">
      <div class="settings-label"><strong>Mission Text</strong><span>About page mission paragraph</span></div>
      <div class="settings-control">
        <div class="bilingual-inputs">
          <div class="form-group"><label>English</label><textarea name="settings[about_mission][en]"><?= htmlspecialchars(sv($settings,'about_mission')) ?></textarea></div>
          <div class="form-group"><label>فارسی</label><textarea name="settings[about_mission][fa]" dir="rtl"><?= htmlspecialchars(sv($settings,'about_mission','fa')) ?></textarea></div>
        </div>
      </div>
    </div>
  </div>

  <!-- ===== CONTACT ===== -->
  <div class="settings-section">
    <div class="settings-section-title">📞 Contact Information</div>

    <?php
    $contactFields = [
      'contact_email'   => ['Email Address', 'email'],
      'contact_phone'   => ['Phone Number', 'phone'],
      'contact_address' => ['Office Address', 'address'],
    ];
    foreach ($contactFields as $key => [$label, $icon]):
    ?>
    <div class="settings-row">
      <div class="settings-label"><strong><?= $label ?></strong></div>
      <div class="settings-control">
        <div class="bilingual-inputs">
          <div class="form-group"><label>English / Value</label><input type="text" name="settings[<?= $key ?>][en]" value="<?= htmlspecialchars(sv($settings,$key)) ?>"></div>
          <div class="form-group"><label>فارسی</label><input type="text" name="settings[<?= $key ?>][fa]" value="<?= htmlspecialchars(sv($settings,$key,'fa')) ?>" dir="rtl"></div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div style="padding:0 0 32px">
    <button type="submit" class="btn-save" style="padding:14px 40px;font-size:1rem">💾 Save All Settings</button>
  </div>

</form>

<style>
.settings-section { background:#fff; border-radius:12px; box-shadow:0 2px 12px rgba(0,0,0,0.06); margin-bottom:24px; overflow:hidden; }
.settings-section-title { padding:16px 24px; background:var(--midnight); color:#fff; font-weight:700; font-size:0.95rem; letter-spacing:0.3px; }
.settings-row { display:grid; grid-template-columns:240px 1fr; gap:24px; padding:20px 24px; border-bottom:1px solid var(--chalk); align-items:start; }
.settings-row:last-child { border-bottom:none; }
.settings-label strong { display:block; color:var(--midnight); font-size:0.92rem; margin-bottom:4px; }
.settings-label span { color:var(--grey); font-size:0.82rem; line-height:1.4; }
.bilingual-inputs { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.bilingual-inputs .form-group { margin-bottom:0; }
.bilingual-inputs textarea { min-height:80px; }
.current-image { display:flex; align-items:center; gap:12px; margin-bottom:12px; padding:10px; background:var(--chalk); border-radius:8px; }
.current-label { font-size:0.8rem; color:var(--grey); }
.file-input { display:block; width:100%; padding:10px; border:2px dashed var(--chalk); border-radius:8px; font-size:0.9rem; cursor:pointer; background:#fafbff; transition:border-color 0.2s; }
.file-input:hover { border-color:var(--blue); }
.file-hint { display:block; font-size:0.78rem; color:var(--grey); margin-top:6px; }
@media(max-width:768px) {
  .settings-row { grid-template-columns:1fr; gap:12px; }
  .bilingual-inputs { grid-template-columns:1fr; }
}
</style>

<?php include 'includes/admin_footer.php'; ?>
