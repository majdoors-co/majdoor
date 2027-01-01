<?php
$navCats = get_nav_categories();
$cart = get_cart_summary();
$user = Auth::user();
$flashErr = flash('error');
$flashOk = flash('success');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($metaTitle ?? get_setting('meta_title', 'Majdoors — Construction Materials & Skilled Services')) ?></title>
  <meta name="description" content="<?= e($metaDescription ?? get_setting('meta_description', 'Fast delivery of building materials & verified skilled workforce.')) ?>">
  <meta name="csrf-token" content="<?= e(CSRF::token()) ?>">
  <link rel="icon" href="/favicon.png" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/css/app.css">
</head>
<body>

<header class="site-header">
  <div class="header-main-wrap">
  <div class="container">
    <div class="header-main">
      <a href="/" class="brand">
        <img src="/favicon.png" alt="Majdoors Logo" class="brand-logo">
        Majdoors<span>.</span>
      </a>

      <button type="button" class="pincode-btn" id="header-location-btn" data-open-pincode title="Delivery Location">
        <span class="loc-icon" aria-hidden="true">
          <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/>
            <circle cx="12" cy="10" r="3"/>
          </svg>
          <span class="loc-cut"></span>
        </span>
        <span class="loc-pin" data-pincode-val><?= $cart['pincode'] !== '' ? e($cart['pincode']) : '------' ?></span>
      </button>

      <nav class="top-nav">
        <a href="/">Home</a>
        <a href="/services">Services</a>
        <a href="/category/building-construction-materials">Mart</a>
        <a href="/interiors">Interiors</a>
        <a href="/about">About</a>
        <a href="/contact">Contact</a>
      </nav>

      <div class="search-wrap desktop-search">
        <form action="/search" method="GET" class="search-form">
          <input type="text" name="q" autocomplete="off" placeholder="Search..." value="<?= e($_GET['q'] ?? '') ?>">
          <button type="submit" aria-label="Search">🔍</button>
        </form>
      </div>

      <div class="header-actions">
        <a href="tel:<?= e(preg_replace('/\s+/', '', get_setting('support_phone', '+919876543210'))) ?>" class="call-btn" title="Call Us">
          📞 <span>Call</span>
        </a>
        <?php if ($user): ?>
          <div class="profile-menu">
            <button type="button" class="profile-trigger" data-profile-toggle>
              👤 <?= e(explode(' ', $user['full_name'])[0]) ?> ▾
            </button>
            <div class="profile-dropdown">
              <?php if (Auth::isAdmin()): ?>
                <a href="/admin" class="admin-link">⚡ Admin Panel</a>
              <?php endif; ?>
              <a href="/account">My Profile</a>
              <a href="/account/orders">My Orders</a>
              <a href="/account/bookings">Service Bookings</a>
              <a href="/account/addresses">Saved Addresses</a>
              <form action="/logout" method="POST">
                <?= CSRF::field() ?>
                <button type="submit">Logout</button>
              </form>
            </div>
          </div>
        <?php else: ?>
          <a href="/login" class="login-btn">Login</a>
        <?php endif; ?>

        <button type="button" class="cart-btn" data-open-cart>
          🛒 <span class="cart-count" data-cart-count><?= (int)$cart['count'] ?></span>
          <span data-cart-total><?= money($cart['total']) ?></span>
        </button>

        <button type="button" class="hamburger-btn" id="mobile-menu-toggle" aria-label="Menu">☰</button>
      </div>
    </div>

    <!-- Mobile Hamburger Dropdown Menu -->
    <?php $curPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
    <div id="mobile-nav-drawer" class="mobile-nav-drawer">
      <div class="mobile-nav-links">
        <a href="/" class="<?= $curPath === '/' ? 'active' : '' ?>">Home</a>
        <a href="/services" class="<?= str_starts_with($curPath, '/services') ? 'active' : '' ?>">Services</a>
        <a href="/category/building-construction-materials" class="<?= $curPath === '/category/building-construction-materials' ? 'active' : '' ?>">Mart</a>
        <a href="/interiors" class="<?= $curPath === '/interiors' ? 'active' : '' ?>">Interiors</a>
        <a href="/about" class="<?= $curPath === '/about' ? 'active' : '' ?>">About</a>
        <a href="/contact" class="<?= $curPath === '/contact' ? 'active' : '' ?>">Contact</a>
      </div>
    </div>
  </div>
  </div>

  <nav class="cat-nav">
    <div class="container cat-nav-flex">
      <div class="desktop-cat-list">
        <?php foreach ($navCats['products'] as $c): ?>
          <a href="/category/<?= e($c['slug']) ?>" class="cat-pill <?= $curPath === '/category/' . $c['slug'] ? 'active' : '' ?>"><?= e($c['name']) ?></a>
        <?php endforeach; ?>
      </div>

      <div class="cat-drop-wrap mobile-only-cat">
        <button type="button" class="cat-drop-btn" id="cat-drop-toggle">☰ <span class="cat-label">Categories ▾</span></button>
        <div id="cat-drop-menu" class="cat-drop-menu">
          <?php foreach ($navCats['products'] as $c): ?>
            <a href="/category/<?= e($c['slug']) ?>" class="<?= $curPath === '/category/' . $c['slug'] ? 'active' : '' ?>"><?= e($c['name']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="search-wrap search-in-cat mobile-only-search">
        <form action="/search" method="GET" class="search-form">
          <input type="text" name="q" id="live-search-input" autocomplete="off" placeholder="Search cement, wires, paints, plumber..." value="<?= e($_GET['q'] ?? '') ?>">
          <button type="submit" aria-label="Search">🔍</button>
        </form>
        <div id="search-dropdown" class="search-dropdown"></div>
      </div>
    </div>
  </nav>
</header>

<main class="container" style="min-height: 60vh;">
  <?php if ($flashErr): ?>
    <div class="alert alert-error" style="margin-top:20px;"><?= e($flashErr) ?></div>
  <?php endif; ?>
  <?php if ($flashOk): ?>
    <div class="alert alert-success" style="margin-top:20px;"><?= e($flashOk) ?></div>
  <?php endif; ?>

  <?= $content ?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <a href="/" class="brand" style="color:#fff;margin-bottom:12px;">
          <img src="/favicon.png" alt="Majdoors Logo" class="brand-logo"> Majdoors<span>.</span>
        </a>
        <p style="font-size:0.88rem;color:#94a3b8;max-width:300px;margin:0;">
          <?= e(get_setting('tagline', 'Construction materials & verified skilled workforce delivered fast.')) ?>
        </p>
        <p style="font-size:0.84rem;color:#94a3b8;margin-top:12px;">
          📞 <?= e(get_setting('support_phone', '+91 98765 43210')) ?><br>
          ✉️ <?= e(get_setting('support_email', 'support@majdoors.com')) ?>
        </p>
      </div>
      <div>
        <h4>Materials</h4>
        <?php foreach (array_slice($navCats['products'], 0, 5) as $c): ?>
          <a href="/category/<?= e($c['slug']) ?>"><?= e($c['name']) ?></a>
        <?php endforeach; ?>
      </div>
      <div>
        <h4>Services</h4>
        <?php foreach (array_slice($navCats['services'], 0, 5) as $c): ?>
          <a href="/services/<?= e($c['slug']) ?>"><?= e($c['name']) ?></a>
        <?php endforeach; ?>
      </div>
      <div>
        <h4>Account</h4>
        <a href="/login">Login / Register</a>
        <a href="/account">My Profile</a>
        <a href="/account/orders">My Orders</a>
        <a href="/account/bookings">Service Bookings</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Majdoors.com — All rights reserved.</span>
      <span>GSTIN: <?= e(get_setting('gstin', '10AABCM1234A1Z5')) ?></span>
    </div>
  </div>
</footer>

<!-- Slide-over Cart Drawer -->
<div id="drawer-backdrop" class="drawer-backdrop"></div>
<aside id="cart-drawer" class="cart-drawer" aria-label="Shopping Cart">
  <div class="drawer-head">
    <h3>Your Cart (<span data-cart-count><?= (int)$cart['count'] ?></span>)</h3>
    <button type="button" class="drawer-close" data-close-cart>✕</button>
  </div>
  <div id="cart-drawer-body" class="drawer-body"></div>
  <div id="cart-drawer-foot" class="drawer-foot" style="display:none;">
    <form id="coupon-form" class="coupon-row">
      <input type="text" id="coupon-input" placeholder="Coupon code (e.g. FIRST100)">
      <button type="submit" class="btn btn-dark btn-sm">Apply</button>
    </form>
    <div id="coupon-status" style="margin-bottom:8px;"></div>
    <div class="bill-row"><span>Item Total</span><span id="bill-subtotal">₹0</span></div>
    <div class="bill-row"><span>Delivery Fee</span><span id="bill-delivery">FREE</span></div>
    <div class="bill-row"><span>Coupon Discount</span><span id="bill-discount">₹0</span></div>
    <div class="bill-row total"><span>To Pay</span><span id="bill-total">₹0</span></div>
    <a href="/checkout" class="btn btn-primary" style="width:100%;margin-top:12px;">Proceed to Checkout →</a>
  </div>
</aside>

<!-- Mobile Floating Cart Bar -->
<button type="button" id="mobile-cart-bar" class="mobile-cart-bar <?= $cart['count'] > 0 ? 'has-items' : '' ?>" data-open-cart>
  <span><span data-cart-count><?= (int)$cart['count'] ?></span> items · <span data-cart-total><?= money($cart['total']) ?></span></span>
  <span>View Cart →</span>
</button>

<!-- Pincode Modal -->
<div id="pincode-modal" class="modal-backdrop">
  <div class="modal-card">
    <h3 style="margin:0 0 6px;">Select Delivery Pincode</h3>
    <p style="margin:0 0 14px;font-size:0.86rem;color:#64748b;">Check 2-hour delivery & workforce availability in your area.</p>
    <form id="pincode-form" style="display:flex;gap:8px;">
      <input type="text" id="pincode-input" class="form-control" maxlength="6" placeholder="e.g. 800001" value="<?= e($cart['pincode']) ?>">
      <button type="submit" class="btn btn-primary">Check</button>
    </form>
    <button type="button" id="auto-locate-btn" class="btn btn-outline btn-sm" style="width:100%;margin-top:10px;">📍 Auto-Detect My Pincode</button>
    <button type="button" data-close-pincode style="margin-top:12px;border:0;background:transparent;color:#64748b;cursor:pointer;font-size:0.84rem;">Close</button>
  </div>
</div>

<div class="floating-contact" aria-label="Quick Contact">
  <a href="tel:<?= e(preg_replace('/\s+/', '', get_setting('support_phone', '+919876543210'))) ?>" class="float-btn float-call" title="Call Majdoors" aria-label="Call Majdoors">
    <svg viewBox="0 0 24 24" width="32" height="32" fill="#ea580c">
      <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.07 21 3 13.93 3 5a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/>
    </svg>
  </a>
  <a href="https://wa.me/<?= e(get_setting('whatsapp_number', '919876543210')) ?>?text=Hi%20Majdoors%2C%20I%20need%20help%20with%20materials%20or%20workers." target="_blank" rel="noopener" class="float-btn float-wa" title="WhatsApp Majdoors" aria-label="WhatsApp Majdoors">
    <svg viewBox="0 0 32 32" width="34" height="34" fill="#16a34a">
      <path d="M16 .5C7.44.5.5 7.44.5 16c0 2.74.72 5.41 2.08 7.77L.5 31.5l7.91-2.07A15.44 15.44 0 0 0 16 31.5C24.56 31.5 31.5 24.56 31.5 16S24.56.5 16 .5zm0 28.2a12.66 12.66 0 0 1-6.46-1.77l-.46-.27-4.69 1.23 1.25-4.57-.3-.47A12.67 12.67 0 1 1 16 28.7zm6.96-9.51c-.38-.19-2.25-1.11-2.6-1.24-.35-.13-.6-.19-.85.19-.25.38-.98 1.24-1.2 1.49-.22.25-.44.29-.82.1-.38-.19-1.6-.59-3.05-1.88-1.13-1-1.89-2.24-2.11-2.62-.22-.38-.02-.59.17-.78.17-.17.38-.44.57-.66.19-.22.25-.38.38-.63.13-.25.06-.47-.03-.66-.1-.19-.85-2.05-1.17-2.81-.31-.74-.62-.64-.85-.65h-.72c-.25 0-.66.1-1 .47s-1.31 1.28-1.31 3.12 1.34 3.62 1.53 3.87c.19.25 2.64 4.03 6.4 5.65.89.38 1.59.61 2.13.78.9.29 1.71.25 2.36.15.72-.11 2.25-.92 2.57-1.81.31-.88.31-1.64.22-1.8-.09-.16-.34-.25-.72-.44z"/>
    </svg>
  </a>
</div>

<!-- Mobile Bottom Navigation Bar -->
<?php $curPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/'; ?>
<nav class="mobile-bottom-nav" aria-label="Mobile Navigation">
  <a href="/" class="mbn-item <?= $curPath === '/' ? 'active' : '' ?>">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/></svg>
    <span>Home</span>
  </a>
  <a href="/about" class="mbn-item <?= $curPath === '/about' ? 'active' : '' ?>">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 8h.01M11 12h1v4h1"/></svg>
    <span>About</span>
  </a>
  <button type="button" class="mbn-item mbn-cart" data-open-cart>
    <span class="mbn-cart-icon">
      <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
      <em class="mbn-badge" data-cart-count><?= (int)$cart['count'] ?></em>
    </span>
    <span>Cart</span>
  </button>
  <a href="/contact" class="mbn-item <?= $curPath === '/contact' ? 'active' : '' ?>">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2A19.8 19.8 0 0 1 3.1 5.18 2 2 0 0 1 5.11 3h3a2 2 0 0 1 2 1.72c.12.9.34 1.78.65 2.62a2 2 0 0 1-.45 2.11L9.09 10.67a16 16 0 0 0 4.24 4.24l1.22-1.22a2 2 0 0 1 2.11-.45c.84.31 1.72.53 2.62.65A2 2 0 0 1 22 16.92z"/></svg>
    <span>Contact</span>
  </a>
  <a href="<?= $user ? '/account' : '/login' ?>" class="mbn-item <?= (str_starts_with($curPath, '/account') || $curPath === '/login') ? 'active' : '' ?>">
    <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
    <span>Account</span>
  </a>
</nav>

<div id="app-toast" class="toast"></div>
<script src="/assets/js/app.js"></script>
</body>
</html>
