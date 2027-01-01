<h1 style="margin:0 0 18px;">Serviceable Pincodes</h1>
<form action="/admin/pincodes" method="POST" class="stat-card" style="margin-bottom:24px;">
  <?= CSRF::field() ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:12px;">
    <div class="form-group"><label>Pincode *</label><input name="pincode" class="form-control" maxlength="6" required></div>
    <div class="form-group"><label>City</label><input name="city" class="form-control" value="Patna"></div>
    <div class="form-group"><label>State</label><input name="state" class="form-control" value="Bihar"></div>
    <div class="form-group"><label>ETA Label</label><input name="eta_label" class="form-control" value="Delivery in 2 hours"></div>
    <div class="form-group"><label>Delivery Fee ₹</label><input type="number" name="delivery_fee" class="form-control" value="49"></div>
    <div class="form-group"><label>Free Above ₹</label><input type="number" name="free_above" class="form-control" value="999"></div>
  </div>
  <button type="submit" class="btn btn-primary btn-sm">Add Pincode</button>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>Pincode</th><th>City</th><th>ETA</th><th>Fee</th><th>Free Above</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($pincodes as $p): ?>
        <tr>
          <td><strong><?= e($p['pincode']) ?></strong></td>
          <td><?= e($p['city']) ?>, <?= e($p['state']) ?></td>
          <td><?= e($p['eta_label']) ?></td>
          <td><?= money($p['delivery_fee']) ?></td>
          <td><?= money($p['free_above']) ?></td>
          <td>
            <form action="/admin/pincodes/delete" method="POST">
              <?= CSRF::field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
