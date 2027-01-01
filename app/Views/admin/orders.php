<h1 style="margin:0 0 18px;">Orders & Service Bookings</h1>
<div class="table-wrap">
  <table>
    <thead><tr><th>Order #</th><th>Customer</th><th>Type</th><th>Total</th><th>Payment</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php if (empty($orders)): ?><tr><td colspan="7" style="text-align:center;color:#64748b;">No orders yet.</td></tr><?php endif; ?>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><strong><?= e($o['order_number']) ?></strong></td>
          <td><?= e($o['full_name']) ?><div style="font-size:0.78rem;color:#64748b;"><?= e($o['delivery_mobile']) ?></div></td>
          <td style="text-transform:capitalize;"><?= e($o['order_type']) ?></td>
          <td><strong><?= money($o['total_amount']) ?></strong></td>
          <td style="text-transform:uppercase;"><?= e($o['payment_method']) ?></td>
          <td><span class="badge badge-<?= e($o['status']) ?>"><?= e(str_replace('_', ' ', $o['status'])) ?></span></td>
          <td><a href="/admin/orders/<?= (int)$o['id'] ?>" class="btn btn-outline btn-sm">View / Update</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
