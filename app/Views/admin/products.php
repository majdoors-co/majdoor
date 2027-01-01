<h1 style="margin:0 0 18px;">Products Catalog</h1>
<form action="/admin/products" method="POST" class="stat-card" style="margin-bottom:24px;">
  <?= CSRF::field() ?>
  <h3 style="margin:0 0 14px;">Add New Product</h3>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
    <div class="form-group"><label>Title *</label><input name="title" class="form-control" required></div>
    <div class="form-group"><label>SKU</label><input name="sku" class="form-control" placeholder="Auto if blank"></div>
    <div class="form-group"><label>Brand</label><input name="brand" class="form-control"></div>
    <div class="form-group"><label>Category *</label>
      <select name="category_id" class="form-control" required>
        <?php foreach ($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label>Unit</label><input name="unit" class="form-control" value="Piece"></div>
    <div class="form-group"><label>MRP (₹)</label><input type="number" step="0.01" name="mrp" class="form-control"></div>
    <div class="form-group"><label>Selling Price (₹) *</label><input type="number" step="0.01" name="selling_price" class="form-control" required></div>
    <div class="form-group"><label>Stock Qty</label><input type="number" name="stock_qty" class="form-control" value="50"></div>
  </div>
  <div style="display:flex;gap:16px;align-items:center;margin-top:8px;">
    <label style="font-size:0.86rem;"><input type="checkbox" name="is_featured" value="1"> Featured</label>
    <label style="font-size:0.86rem;"><input type="checkbox" name="is_bestseller" value="1"> Bestseller</label>
    <button type="submit" class="btn btn-primary btn-sm">Add Product</button>
  </div>
</form>

<div class="table-wrap">
  <table>
    <thead><tr><th>SKU</th><th>Title</th><th>Category</th><th>Price</th><th>Stock</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($products as $p): ?>
        <tr>
          <td><?= e($p['sku']) ?></td>
          <td><strong><?= e($p['title']) ?></strong></td>
          <td><?= e($p['category_name']) ?></td>
          <td><?= money($p['selling_price']) ?></td>
          <td><?= (int)$p['stock_qty'] ?></td>
          <td>
            <form action="/admin/products/delete" method="POST" onsubmit="return confirm('Delete product?')">
              <?= CSRF::field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
