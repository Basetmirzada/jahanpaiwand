<?php
session_start();
require_once '../includes/db.php';
if (!empty($_SESSION['admin_id'])) {
    header('Location: ' . base_url('admin/index.php'));
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id']   = $user['id'];
        $_SESSION['admin_user'] = $user['username'];
        header('Location: ' . base_url('admin/index.php'));
        exit;
    }
    $error = 'Invalid username or password.';
}

// Load logo from settings for the login screen
$logoSrc = '';
try {
    $__s = $pdo->prepare("SELECT value_en FROM settings WHERE setting_key='site_logo'");
    $__s->execute();
    $__row = $__s->fetch();
    if ($__row && $__row['value_en']) $logoSrc = base_url('uploads/' . $__row['value_en']);
} catch (Exception $e) {}
if (!$logoSrc) $logoSrc = asset('images/logo.png');
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — JahanPaiwand</title>
  <meta name="robots" content="noindex,nofollow">
  <link rel="icon" type="image/x-icon" href="<?= asset('images/favicon.ico') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>

<div class="login-page">
  <div class="login-box">

    <!-- Logo -->
    <div style="text-align:center;margin-bottom:32px">
      <img src="<?= htmlspecialchars($logoSrc) ?>"
           alt="JahanPaiwand"
           style="height:60px;width:auto;display:inline-block;filter:brightness(0) invert(0)"
           onerror="this.style.display='none';document.getElementById('logoFallback').style.display='block'">
      <div id="logoFallback" style="display:none;font-size:2rem;font-weight:900;color:#0A0B3D;letter-spacing:-1px">
        ✈ JahanPaiwand
      </div>
    </div>

    <h1>JahanPaiwand Admin</h1>
    <p>Sign in to your dashboard</p>

    <?php if ($error): ?>
    <div class="alert alert-error" role="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" novalidate>
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required autofocus
               autocomplete="username"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn-full">Sign In</button>
    </form>

  </div>
</div>

</body>
</html>
