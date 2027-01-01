<h1 style="margin:0 0 18px;">Services Catalog</h1>
<form action="/admin/services" method="POST" class="stat-card" style="margin-bottom:24px;">
  <?= CSRF::field() ?>
  <h3 style="margin:0 0 14px;">Add New Service</h3>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
    <div class="form-group"><label>Title *</label><input name="title" class="form-control" required></div>
    <div class="form-group"><label>Category *</label>
      <select name="category_id" class="form-control" required>
        <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label>Base Price (₹) *</label><input type="number" step="0.01" name="base_price" class="form-control" required></div>
    <div class="form-group"><label>Pricing Unit</label><input name="pricing_unit" class="form-control" value="Per Day"></div>
    <div class="form-group"><label>Duration</label><input name="duration" class="form-control" value="8 Hours"></div>
  </div>
  <div class="form-group"><label>Inclusions</label><input name="inclusions_text" class="form-control" placeholder="What is covered in this service"></div>
  <button type="submit" class="btn btn-primary btn-sm">Add Service</button>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>Title</th><th>Category</th><th>Price</th><th>Unit</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($services as $s): ?>
        <tr>
          <td><strong><?= e($s['title']) ?></strong></td>
          <td><?= e($s['category_name']) ?></td>
          <td><?= money($s['base_price']) ?></td>
          <td><?= e($s['pricing_unit']) ?></td>
          <td>
            <form action="/admin/services/delete" method="POST" onsubmit="return confirm('Delete service?')">
              <?= CSRF::field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
