<div style="margin:28px 0;">
  <h1 style="margin:0 0 14px;">Service Bookings</h1>
  <div class="cat-nav-list" style="margin-bottom:20px;">
    <a href="/account" class="cat-pill">Profile</a>
    <a href="/account/orders" class="cat-pill">My Orders</a>
    <a href="/account/bookings" class="cat-pill active">Service Bookings</a>
    <a href="/account/addresses" class="cat-pill">Saved Addresses</a>
  </div>

  <?php if (empty($bookings)): ?>
    <div style="padding:48px;text-align:center;background:#f8fafc;border-radius:12px;color:#64748b;">No service bookings yet.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Booking #</th><th>Scheduled</th><th>Total</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($bookings as $b): ?>
            <tr>
              <td><strong><?= e($b['order_number']) ?></strong></td>
              <td><?= e($b['service_date'] ?: date('d M Y', strtotime($b['created_at']))) ?> <?= e($b['service_slot'] ?? '') ?></td>
              <td><strong><?= money($b['total_amount']) ?></strong></td>
              <td><span class="badge badge-<?= e($b['status']) ?>"><?= e(str_replace('_', ' ', $b['status'])) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
