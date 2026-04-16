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
      <a href="<?= base_url('login') ?>" class="auth-tab">Sign In</a>
      <a href="<?= base_url('register') ?>" class="auth-tab active">Create Account</a>
    </div>
    <div class="auth-body">
      <div class="auth-greeting">
        <h2>Join Mang Inasar! 🍗</h2>
        <p>Create your account and start ordering</p>
      </div>

      <?php if ($error): ?>
        <div class="auth-alert error">❌ <?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form action="<?= base_url('register/post') ?>" method="POST">
        <div class="form-row-2">
          <div class="form-group">
            <label>First Name <span class="req">*</span></label>
            <input type="text" name="fname" class="form-control" placeholder="Juan" required value="<?= $this->input->post('fname') ?>">
          </div>
          <div class="form-group">
            <label>Last Name <span class="req">*</span></label>
            <input type="text" name="lname" class="form-control" placeholder="dela Cruz" required value="<?= $this->input->post('lname') ?>">
          </div>
        </div>
        <div class="form-group">
          <label>Email Address <span class="req">*</span></label>
          <input type="email" name="email" class="form-control" placeholder="you@example.com" required value="<?= $this->input->post('email') ?>">
        </div>
        <div class="form-group">
          <label>Phone Number <span class="req">*</span></label>
          <input type="tel" name="phone" class="form-control" placeholder="09XX XXX XXXX" required value="<?= $this->input->post('phone') ?>">
        </div>
        <div class="form-group">
          <label>Delivery Address</label>
          <input type="text" name="address" class="form-control" placeholder="House #, Street, Barangay, City" value="<?= $this->input->post('address') ?>">
        </div>
        <div class="form-group">
          <label>Password <span class="req">*</span></label>
          <div class="input-wrap">
            <input type="password" name="password" id="pw1" class="form-control" placeholder="At least 6 characters" required style="padding-right:42px" oninput="checkStrength(this.value)">
            <button type="button" class="toggle-pw" onclick="togglePw('pw1',this)">👁️</button>
          </div>
          <div class="pw-strength"><div class="pw-bar"><div id="pw-fill"></div></div><div id="pw-label"></div></div>
        </div>
        <div class="form-group">
          <label>Confirm Password <span class="req">*</span></label>
          <div class="input-wrap">
            <input type="password" name="confirm" id="pw2" class="form-control" placeholder="Re-enter your password" required style="padding-right:42px">
            <button type="button" class="toggle-pw" onclick="togglePw('pw2',this)">👁️</button>
          </div>
        </div>
        <div class="terms-row">
          <input type="checkbox" name="terms" id="terms" required>
          <label for="terms">I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a></label>
        </div>
        <button type="submit" class="auth-btn">🍗 Create Account</button>
      </form>

      <div class="auth-divider">or</div>
      <a href="<?= base_url() ?>" class="guest-btn">👤 Continue as Guest</a>
      <div class="switch-hint">Already have an account? <a href="<?= base_url('login') ?>">Sign in here</a></div>
    </div>
  </div>
</div>

<script>
function togglePw(id,btn){var e=document.getElementById(id);e.type=e.type==='password'?'text':'password';btn.textContent=e.type==='password'?'👁️':'🙈';}
function checkStrength(v){
  var f=document.getElementById('pw-fill'),l=document.getElementById('pw-label');
  if(!v){f.style.width='0';l.textContent='';return;}
  var s=0;if(v.length>=6)s++;if(v.length>=10)s++;if(/[A-Z]/.test(v))s++;if(/[0-9]/.test(v))s++;if(/[^A-Za-z0-9]/.test(v))s++;
  var lvls=[{w:'20%',c:'#e74c3c',t:'Very weak'},{w:'40%',c:'#e67e22',t:'Weak'},{w:'60%',c:'#f1c40f',t:'Fair'},{w:'80%',c:'#2ecc71',t:'Strong'},{w:'100%',c:'#27ae60',t:'Very strong 💪'}];
  var lv=lvls[Math.min(s-1,4)]||lvls[0];
  f.style.width=lv.w;f.style.background=lv.c;l.textContent=lv.t;l.style.color=lv.c;
}
</script>
</body>
</html>
