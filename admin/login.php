<?php
require_once '../includes/db.php';

// Already logged in → go to dashboard
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . base_url('admin/index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $maxAttempts = (int)($env['RATE_LIMIT_LOGIN'] ?? 5);
    $window = (int)($env['RATE_LIMIT_WINDOW'] ?? 300);
    $lockoutKey = '_lockout_login_' . md5(get_client_ip());

    if (!empty($_SESSION[$lockoutKey]) && $_SESSION[$lockoutKey] > time()) {
        $remaining = max(1, (int)ceil(($_SESSION[$lockoutKey] - time()) / 60));
        $error = 'Too many login attempts. Please try again in ' . $remaining . ' minute(s).';
    } elseif (!rate_limit_check('login', $maxAttempts, $window)) {
        $_SESSION[$lockoutKey] = time() + $window;
        $error = 'Too many login attempts. Please try again in a few minutes.';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username && $password) {
            $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? LIMIT 1");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password'])) {
                unset($_SESSION[$lockoutKey]);
                session_regenerate_id(true);
                $_SESSION['admin_id']   = $user['id'];
                $_SESSION['admin_user'] = $user['username'];
                $_SESSION['logged_in_at'] = time();
                header('Location: ' . base_url('admin/index.php'));
                exit;
            }
        }
        $error = 'Invalid username or password.';
    }
}

// Load logo and favicon dynamically
$logoSrc = $favHref = '';
try {
    $__stmt = $pdo->query("SELECT setting_key, value_en FROM settings WHERE setting_key IN ('logo_admin','site_logo','favicon')");
    $__logos = [];
    foreach ($__stmt->fetchAll() as $__r) $__logos[$__r['setting_key']] = $__r['value_en'];
    // Prefer logo_admin, fall back to site_logo
    $__key   = !empty($__logos['logo_admin']) ? 'logo_admin' : 'site_logo';
    if (!empty($__logos[$__key])) $logoSrc = base_url('uploads/' . $__logos[$__key]);
    $__fav   = $__logos['favicon'] ?? '';
    $favHref = $__fav ? base_url('uploads/' . $__fav) : asset('images/favicon.ico');
} catch (Exception $e) {
    $favHref = asset('images/favicon.ico');
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — JahanPaiwand</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/x-icon" href="<?= htmlspecialchars($favHref) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>

<div class="login-page">
  <div class="login-box">

    <!-- Dynamic logo -->
    <div style="text-align:center;margin-bottom:32px">
      <?php if ($logoSrc): ?>
      <img src="<?= htmlspecialchars($logoSrc) ?>"
           alt="JahanPaiwand"
           style="height:56px;width:auto;display:inline-block"
           onerror="this.style.display='none';document.getElementById('loginLogoFallback').style.display='block'">
      <div id="loginLogoFallback" style="display:none;font-size:1.8rem;font-weight:900;color:var(--navy);letter-spacing:-1px">
        ✈ JahanPaiwand
      </div>
      <?php else: ?>
      <div style="font-size:1.8rem;font-weight:900;color:var(--navy);letter-spacing:-1px">
        ✈ JahanPaiwand
      </div>
      <?php endif; ?>
    </div>

    <h1>Admin Panel</h1>
    <p>Sign in to manage your website</p>

    <?php if ($error): ?>
    <div class="alert alert-error" role="alert" aria-live="assertive">
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <?= csrf_field() ?>
      <div class="form-group">
        <label for="login_username">Username</label>
        <input type="text"
               id="login_username"
               name="username"
               required
               autofocus
               autocomplete="username"
               spellcheck="false"
               maxlength="100"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="login_password">Password</label>
        <input type="password"
               id="login_password"
               name="password"
               required
               autocomplete="current-password"
               maxlength="255">
      </div>
      <button type="submit" class="btn-full">Sign In →</button>
    </form>

  </div>
</div>

</body>
</html>
