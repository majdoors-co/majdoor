<?php
$flashErr = flash('error');
$flashOk = flash('success');
$active = $activeNav ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($metaTitle ?? 'Admin — Majdoors') ?></title>
  <meta name="csrf-token" content="<?= e(CSRF::token()) ?>">
  <link rel="icon" href="/favicon.png" type="image/png">
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>
<div class="admin-shell">
  <aside class="admin-sidebar">
    <a href="/" class="brand" style="color:#fff;padding:6px 10px 16px;">
      <img src="/favicon.png" alt="Majdoors Logo" class="brand-logo"> Majdoors<span>.</span>
    </a>
    <a href="/admin" class="<?= $active === 'dashboard' ? 'active' : '' ?>">📊 Dashboard</a>
    <a href="/admin/orders" class="<?= $active === 'orders' ? 'active' : '' ?>">📦 Orders & Bookings</a>
    <a href="/admin/categories" class="<?= $active === 'categories' ? 'active' : '' ?>">🗂️ Categories</a>
    <a href="/admin/products" class="<?= $active === 'products' ? 'active' : '' ?>">🧱 Products</a>
    <a href="/admin/services" class="<?= $active === 'services' ? 'active' : '' ?>">👷 Services</a>
    <a href="/admin/coupons" class="<?= $active === 'coupons' ? 'active' : '' ?>">🎟️ Coupons</a>
    <a href="/admin/pincodes" class="<?= $active === 'pincodes' ? 'active' : '' ?>">📍 Pincodes</a>
    <a href="/admin/users" class="<?= $active === 'users' ? 'active' : '' ?>">👥 Users</a>
    <a href="/admin/settings" class="<?= $active === 'settings' ? 'active' : '' ?>">⚙️ Settings</a>
    <div style="margin-top:auto;padding-top:16px;border-top:1px solid rgba(255,255,255,0.12);">
      <a href="/">← Back to Storefront</a>
      <a href="/logout">Logout</a>
    </div>
  </aside>
  <main class="admin-main">
    <?php if ($flashErr): ?><div class="alert alert-error"><?= e($flashErr) ?></div><?php endif; ?>
    <?php if ($flashOk): ?><div class="alert alert-success"><?= e($flashOk) ?></div><?php endif; ?>
    <?= $content ?>
  </main>
</div>
</body>
</html>
