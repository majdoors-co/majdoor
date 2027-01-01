<div style="margin:28px 0;">
  <h1 style="margin:0 0 14px;">My Orders</h1>
  <div class="cat-nav-list" style="margin-bottom:20px;">
    <a href="/account" class="cat-pill">Profile</a>
    <a href="/account/orders" class="cat-pill active">My Orders</a>
    <a href="/account/bookings" class="cat-pill">Service Bookings</a>
    <a href="/account/addresses" class="cat-pill">Saved Addresses</a>
  </div>

  <?php if (empty($orders)): ?>
    <div style="padding:48px;text-align:center;background:#f8fafc;border-radius:12px;color:#64748b;">No orders placed yet.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($orders as $o): ?>
            <tr>
              <td><strong><?= e($o['order_number']) ?></strong></td>
              <td><?= e(date('d M Y', strtotime($o['created_at']))) ?></td>
              <td><strong><?= money($o['total_amount']) ?></strong></td>
              <td style="text-transform:uppercase;"><?= e($o['payment_method']) ?></td>
              <td><span class="badge badge-<?= e($o['status']) ?>"><?= e(str_replace('_', ' ', $o['status'])) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
