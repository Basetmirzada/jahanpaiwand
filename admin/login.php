<?php
session_start();
require_once '../includes/db.php';
if (!empty($_SESSION['admin_id'])) { header('Location: '.base_url('admin/index.php')); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id']   = $user['id'];
        $_SESSION['admin_user'] = $user['username'];
        header('Location: '.base_url('admin/index.php'));
        exit;
    }
    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login – Raham</title>
  <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>
<body>
<div class="login-page">
  <div class="login-box">
    <div style="text-align:center;margin-bottom:8px">
      <img src="<?= asset('images/logo.png') ?>" alt="Raham" style="height:72px;width:auto;mix-blend-mode:lighten;display:inline-block">
    </div>
    <h1>Raham Admin</h1>
    <p>Sign in to your dashboard</p>
    <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
    <form method="POST">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" required autofocus autocomplete="username">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" required autocomplete="current-password">
      </div>
      <button type="submit" class="btn-full">Sign In</button>
    </form>
  </div>
</div>
</body>
</html>
