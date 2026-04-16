<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;600;700&display=swap">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body class="auth-page">

<nav class="auth-nav">
  <a href="<?= base_url() ?>" class="logo-wrap">
    <div class="logo-img"><img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="Logo" onerror="this.parentElement.innerHTML='🔥'"></div>
    <div class="logo-text"><?= isset($settings['restaurant_name']) ? $settings['restaurant_name'] : 'Mang Inasar' ?><span>Authentic Inasal</span></div>
  </a>
  <a href="<?= base_url() ?>" class="back-link">← Back to Menu</a>
</nav>

<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-tabs">
      <a href="<?= base_url('login') ?>" class="auth-tab active">Sign In</a>
      <a href="<?= base_url('register') ?>" class="auth-tab">Create Account</a>
    </div>
    <div class="auth-body">
      <div class="auth-greeting">
        <h2>Welcome back! 👋</h2>
        <p>Sign in to your account</p>
      </div>

      <?php if ($error): ?>
        <div class="auth-alert error">❌ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="<?= base_url('login/post') ?>" method="POST">
        <div class="form-group">
          <label>Email or Phone <span class="req">*</span></label>
          <input type="text" name="identifier" class="form-control" placeholder="email@example.com or 09XXXXXXXXX" required autofocus>
        </div>
        <div class="form-group">
          <label>Password <span class="req">*</span></label>
          <div class="input-wrap">
            <input type="password" name="password" id="pw-input" class="form-control" placeholder="Enter your password" required style="padding-right:42px">
            <button type="button" class="toggle-pw" onclick="togglePw('pw-input',this)">👁️</button>
          </div>
        </div>
        <button type="submit" class="auth-btn">🔥 Sign In</button>
      </form>

      <div class="auth-divider">or</div>
      <a href="<?= base_url() ?>" class="guest-btn">👤 Continue as Guest</a>
      <div class="switch-hint">Don't have an account? <a href="<?= base_url('register') ?>">Create one here</a></div>
    </div>
  </div>
</div>

<script>
function togglePw(id, btn) {
  var el = document.getElementById(id);
  el.type = el.type === 'password' ? 'text' : 'password';
  btn.textContent = el.type === 'password' ? '👁️' : '🙈';
}
</script>
</body>
</html>
