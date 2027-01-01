<h1 style="margin:0 0 18px;">Coupons</h1>
<form action="/admin/coupons" method="POST" class="stat-card" style="margin-bottom:24px;">
  <?= CSRF::field() ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;">
    <div class="form-group"><label>Code *</label><input name="code" class="form-control" required placeholder="SAVE100"></div>
    <div class="form-group"><label>Type</label><select name="type" class="form-control"><option value="flat">Flat ₹</option><option value="percent">Percent %</option></select></div>
    <div class="form-group"><label>Value *</label><input type="number" step="0.01" name="value" class="form-control" required></div>
    <div class="form-group"><label>Min Order ₹</label><input type="number" step="0.01" name="min_order_amount" class="form-control" value="500"></div>
    <div class="form-group"><label>Expiry Date</label><input type="date" name="expires_at" class="form-control"></div>
  </div>
  <button type="submit" class="btn btn-primary btn-sm">Add Coupon</button>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>Code</th><th>Type</th><th>Value</th><th>Min Order</th><th>Expiry</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($coupons as $c): ?>
        <tr>
          <td><strong><?= e($c['code']) ?></strong></td>
          <td><?= e($c['type']) ?></td>
          <td><?= e((string)$c['value']) ?></td>
          <td><?= money($c['min_order_amount']) ?></td>
          <td><?= e($c['expires_at'] ?: 'Never') ?></td>
          <td>
            <form action="/admin/coupons/delete" method="POST">
              <?= CSRF::field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
