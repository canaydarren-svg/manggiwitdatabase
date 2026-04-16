<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login – Mang Inasar</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;600;700&display=swap">
  <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <div class="login-logo">🔥 Mang Inasar</div>
    <div class="login-sub">Admin Panel – Staff Access Only</div>
    <?php if ($error): ?>
      <div class="login-err" style="display:block"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST" action="<?= base_url('admin/login/post') ?>">
      <div class="form-group">
        <label>Username</label>
        <input type="text" name="username" class="fc" placeholder="admin" required autofocus autocomplete="username">
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="fc" placeholder="••••••••" required autocomplete="current-password">
      </div>
      <button type="submit" class="login-btn">Login</button>
    </form>
    <p class="login-hint">Default: <b>admin</b> / <b>admin123</b></p>
  </div>
</div>
</body>
</html>
