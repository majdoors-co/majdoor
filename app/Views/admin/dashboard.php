<h1 style="margin:0 0 18px;">Overview Dashboard</h1>
<div class="stat-grid">
  <div class="stat-card"><div class="stat-label">Total Revenue</div><div class="stat-value"><?= money($revenue) ?></div></div>
  <div class="stat-card"><div class="stat-label">Today's Orders</div><div class="stat-value"><?= (int)$todayOrders ?></div></div>
  <div class="stat-card"><div class="stat-label">Active Bookings</div><div class="stat-value"><?= (int)$activeBookings ?></div></div>
  <div class="stat-card"><div class="stat-label">Total Customers</div><div class="stat-value"><?= (int)$totalCustomers ?></div></div>
</div>

<h2 style="font-size:1.15rem;margin:24px 0 12px;">Recent Orders</h2>
<div class="table-wrap">
  <table>
    <thead><tr><th>Order #</th><th>Customer</th><th>Type</th><th>Total</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php if (empty($recentOrders)): ?>
        <tr><td colspan="6" style="text-align:center;color:#64748b;">No orders yet.</td></tr>
      <?php endif; ?>
      <?php foreach ($recentOrders as $o): ?>
        <tr>
          <td><strong><?= e($o['order_number']) ?></strong></td>
          <td><?= e($o['full_name']) ?></td>
          <td style="text-transform:capitalize;"><?= e($o['order_type']) ?></td>
          <td><strong><?= money($o['total_amount']) ?></strong></td>
          <td><span class="badge badge-<?= e($o['status']) ?>"><?= e(str_replace('_', ' ', $o['status'])) ?></span></td>
          <td><a href="/admin/orders/<?= (int)$o['id'] ?>" class="btn btn-outline btn-sm">Manage</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php if (!empty($lowStock)): ?>
  <h2 style="font-size:1.15rem;margin:28px 0 12px;color:#b91c1c;">Low Stock Alerts (≤ 40)</h2>
  <div class="table-wrap">
    <table>
      <thead><tr><th>SKU</th><th>Product</th><th>Stock Left</th></tr></thead>
      <tbody>
        <?php foreach ($lowStock as $p): ?>
          <tr><td><?= e($p['sku']) ?></td><td><?= e($p['title']) ?></td><td><strong style="color:#dc2626;"><?= (int)$p['stock_qty'] ?></strong></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
