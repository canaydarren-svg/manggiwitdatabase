<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($title) ? $title . ' – Admin' : 'Admin Panel' ?> | Mang Inasar</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;600;700&display=swap">
  <link rel="stylesheet" href="<?= base_url('assets/css/admin.css') ?>">
</head>
<body>

<div class="admin-layout">

  <!-- SIDEBAR -->
  <aside class="admin-sidebar">
    <div class="abrand">
      <div class="abrand-name">🔥 Mang Inasar</div>
      <div class="abrand-sub">Admin Panel</div>
    </div>
    <nav class="anav">
      <div class="anav-section">
        <div class="anav-label">Main</div>
        <a href="<?= base_url('admin/dashboard') ?>" class="anav-link <?= ($active_page=='dashboard') ? 'active' : '' ?>">
          <span class="anav-icon">📊</span> Dashboard
        </a>
        <a href="<?= base_url('admin/orders') ?>" class="anav-link <?= ($active_page=='orders') ? 'active' : '' ?>">
          <span class="anav-icon">📦</span> Orders
        </a>
      </div>
      <div class="anav-section">
        <div class="anav-label">Manage</div>
        <a href="<?= base_url('admin/menu') ?>" class="anav-link <?= ($active_page=='menu') ? 'active' : '' ?>">
          <span class="anav-icon">🍽️</span> Menu Items
        </a>
        <a href="<?= base_url('admin/customers') ?>" class="anav-link <?= ($active_page=='customers') ? 'active' : '' ?>">
          <span class="anav-icon">👥</span> Customers
        </a>
      </div>
      <div class="anav-section">
        <div class="anav-label">Account</div>
        <a href="<?= base_url('admin/settings') ?>" class="anav-link <?= ($active_page=='settings') ? 'active' : '' ?>">
          <span class="anav-icon">⚙️</span> Settings
        </a>
        <a href="<?= base_url() ?>" target="_blank" class="anav-link">
          <span class="anav-icon">🌐</span> View Website
        </a>
      </div>
    </nav>
    <div class="sidebar-footer">
      <a href="<?= base_url('admin/logout') ?>" class="logout-link">
        <span>🚪</span> Logout
      </a>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="admin-main">
    <div class="admin-topbar">
      <h2><?= isset($title) ? $title : 'Dashboard' ?></h2>
      <div class="auser">
        <div class="avatar"><?= strtoupper(substr($admin_name ?? 'A', 0, 1)) ?></div>
        <span><?= htmlspecialchars($admin_name ?? 'Admin') ?></span>
      </div>
    </div>
    <div class="admin-content">

      <?php if ($this->session->flashdata('success')): ?>
      <div class="flash-success"><?= $this->session->flashdata('success') ?></div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('error')): ?>
      <div class="flash-error"><?= $this->session->flashdata('error') ?></div>
      <?php endif; ?>
