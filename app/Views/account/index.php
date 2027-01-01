<div style="margin:28px 0;">
  <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:20px;">
    <div>
      <h1 style="margin:0;">My Profile</h1>
      <p style="margin:4px 0 0;color:#64748b;"><?= e($profile['email']) ?> · <?= (int)$totalOrders ?> orders</p>
    </div>
    <?php if (Auth::isAdmin()): ?>
      <a href="/admin" class="btn btn-primary">⚡ Open Admin Panel</a>
    <?php endif; ?>
  </div>

  <div class="cat-nav-list" style="margin-bottom:24px;">
    <a href="/account" class="cat-pill active">Profile</a>
    <a href="/account/orders" class="cat-pill">My Orders</a>
    <a href="/account/bookings" class="cat-pill">Service Bookings</a>
    <a href="/account/addresses" class="cat-pill">Saved Addresses</a>
  </div>

  <form action="/account/profile" method="POST" style="max-width:480px;background:#f8fafc;padding:24px;border-radius:14px;">
    <?= CSRF::field() ?>
    <div class="form-group">
      <label>Full Name</label>
      <input type="text" name="full_name" class="form-control" value="<?= e($profile['full_name']) ?>" required>
    </div>
    <div class="form-group">
      <label>Mobile Number</label>
      <input type="tel" name="mobile" class="form-control" value="<?= e($profile['mobile']) ?>" required>
    </div>
    <button type="submit" class="btn btn-dark">Save Changes</button>
  </form>
</div>
