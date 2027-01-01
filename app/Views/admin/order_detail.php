<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;flex-wrap:wrap;gap:10px;">
  <h1 style="margin:0;">Order <?= e($order['order_number']) ?></h1>
  <button type="button" onclick="window.print()" class="btn btn-outline btn-sm">🖨 Print Invoice</button>
</div>

<div class="stat-grid">
  <div class="stat-card">
    <div class="stat-label">Customer</div>
    <strong><?= e($order['delivery_name']) ?></strong>
    <div style="font-size:0.84rem;color:#475569;"><?= e($order['delivery_mobile']) ?> · <?= e($order['email']) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Address</div>
    <div style="font-size:0.86rem;"><?= e($order['delivery_address']) ?>, <?= e($order['delivery_city']) ?>, <?= e($order['delivery_state']) ?> - <?= e($order['delivery_pincode']) ?></div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Update Status</div>
    <form action="/admin/orders/status" method="POST" style="display:flex;gap:8px;margin-top:6px;">
      <?= CSRF::field() ?>
      <input type="hidden" name="id" value="<?= (int)$order['id'] ?>">
      <select name="status" class="form-control" style="padding:6px 10px;">
        <?php foreach (['pending','confirmed','packed','out_for_delivery','delivered','cancelled'] as $st): ?>
          <option value="<?= $st ?>" <?= $order['status'] === $st ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $st)) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Save</button>
    </form>
  </div>
</div>

<div class="table-wrap">
  <table>
    <thead><tr><th>Item</th><th>Type</th><th>Unit Price</th><th>Qty</th><th>Line Total</th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><strong><?= e($it['title']) ?></strong></td>
          <td style="text-transform:capitalize;"><?= e($it['item_type']) ?></td>
          <td><?= money_exact($it['unit_price']) ?></td>
          <td><?= (int)$it['quantity'] ?></td>
          <td><strong><?= money_exact($it['line_total']) ?></strong></td>
        </tr>
      <?php endforeach; ?>
      <tr><td colspan="4" style="text-align:right;">Subtotal</td><td><?= money_exact($order['subtotal']) ?></td></tr>
      <tr><td colspan="4" style="text-align:right;">Discount</td><td>-<?= money_exact($order['discount_amount']) ?></td></tr>
      <tr><td colspan="4" style="text-align:right;">Delivery Fee</td><td><?= money_exact($order['delivery_fee']) ?></td></tr>
      <tr><td colspan="4" style="text-align:right;"><strong>Grand Total (incl. GST <?= money_exact($order['gst_amount']) ?>)</strong></td><td><strong><?= money_exact($order['total_amount']) ?></strong></td></tr>
    </tbody>
  </table>
</div>
