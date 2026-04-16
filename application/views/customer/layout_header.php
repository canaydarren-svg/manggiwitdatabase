<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title : 'Mang Inasar' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@400;500;600;700&display=swap">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<div class="toast-wrap" id="toast-wrap"></div>

<!-- HEADER -->
<header class="site-header">
  <nav class="nav-inner">
    <a href="<?= base_url() ?>" class="logo-wrap">
      <div class="logo-img">
        <img src="<?= base_url('assets/images/logo/logo.png') ?>" alt="Logo"
             onerror="this.parentElement.innerHTML='🔥'">
      </div>
      <div class="logo-text">
        <?= isset($settings['restaurant_name']) ? $settings['restaurant_name'] : 'Mang Inasar' ?>
        <span>Authentic Inasal</span>
      </div>
    </a>

    <ul class="nav-links">
      <li><a href="<?= base_url() ?>">Home</a></li>
      <li><a href="<?= base_url('menu') ?>">Menu</a></li>
      <li><a href="<?= base_url('track') ?>">Track Order</a></li>
      <li><a href="<?= base_url('admin') ?>">Admin</a></li>
    </ul>

    <div class="nav-right">
      <?php if (isset($customer) && $customer): ?>
        <div class="nav-user-info">
          <div class="nav-avatar"><?= strtoupper(substr($customer['name'], 0, 1)) ?></div>
          <span class="nav-user-name"><?= explode(' ', $customer['name'])[0] ?></span>
          <a href="<?= base_url('logout') ?>" class="nav-signout-btn" title="Sign Out">↩</a>
        </div>
      <?php else: ?>
        <a href="<?= base_url('login') ?>" class="signin-nav-btn">Sign In</a>
      <?php endif; ?>
      <button class="cart-btn" id="cart-toggle-btn">
        🛒 Cart <span class="cart-count" id="cart-count">0</span>
      </button>
    </div>
  </nav>
</header>

<?php if ($this->session->flashdata('success')): ?>
<script>window._flashSuccess = <?= json_encode($this->session->flashdata('success')) ?>;</script>
<?php endif; ?>
