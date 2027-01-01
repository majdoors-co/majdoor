<div style="margin:28px 0;">
  <h1 style="margin:0 0 14px;">Saved Addresses</h1>
  <div class="cat-nav-list" style="margin-bottom:20px;">
    <a href="/account" class="cat-pill">Profile</a>
    <a href="/account/orders" class="cat-pill">My Orders</a>
    <a href="/account/bookings" class="cat-pill">Service Bookings</a>
    <a href="/account/addresses" class="cat-pill active">Saved Addresses</a>
  </div>

  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:24px;">
    <div>
      <?php foreach ($addresses as $a): ?>
        <div style="background:#f8fafc;padding:16px;border-radius:12px;margin-bottom:12px;display:flex;justify-content:space-between;gap:12px;">
          <div>
            <strong><?= e($a['label']) ?> — <?= e($a['recipient_name']) ?></strong>
            <div style="font-size:0.86rem;color:#475569;"><?= e($a['address_line']) ?>, <?= e($a['city']) ?>, <?= e($a['state']) ?> - <?= e($a['pincode']) ?></div>
            <div style="font-size:0.82rem;color:#64748b;">📞 <?= e($a['mobile']) ?></div>
          </div>
          <form action="/account/addresses/delete" method="POST">
            <?= CSRF::field() ?>
            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>

    <form action="/account/addresses" method="POST" style="background:#fff;border:1px solid #e2e8f0;padding:20px;border-radius:12px;">
      <?= CSRF::field() ?>
      <h3 style="margin:0 0 14px;">Add New Address</h3>
      <div class="form-group"><label>Label</label><input name="label" class="form-control" value="Home"></div>
      <div class="form-group"><label>Recipient Name</label><input name="recipient_name" class="form-control" required></div>
      <div class="form-group"><label>Mobile</label><input name="mobile" class="form-control" required></div>
      <div class="form-group"><label>Address Line</label><input name="address_line" class="form-control" required></div>
      <div class="form-group"><label>City</label><input name="city" class="form-control" value="Patna" required></div>
      <div class="form-group"><label>State</label><input name="state" class="form-control" value="Bihar" required></div>
      <div class="form-group"><label>Pincode</label><input name="pincode" class="form-control" maxlength="6" required></div>
      <button type="submit" class="btn btn-primary">Save Address</button>
    </form>
  </div>
</div>
