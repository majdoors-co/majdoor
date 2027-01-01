<h1 style="margin:0 0 18px;">Categories & Subcategories</h1>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:18px;margin-bottom:24px;">
  <form action="/admin/categories" method="POST" class="stat-card">
    <?= CSRF::field() ?>
    <h3 style="margin:0 0 12px;">Add Category</h3>
    <div class="form-group"><label>Type</label><select name="type" class="form-control"><option value="product">Product</option><option value="service">Service</option></select></div>
    <div class="form-group"><label>Name</label><input name="name" class="form-control" required></div>
    <div class="form-group"><label>Sort Order</label><input type="number" name="sort_order" class="form-control" value="10"></div>
    <button type="submit" class="btn btn-primary btn-sm">Add Category</button>
  </form>

  <form action="/admin/subcategories" method="POST" class="stat-card">
    <?= CSRF::field() ?>
    <h3 style="margin:0 0 12px;">Add Subcategory</h3>
    <div class="form-group">
      <label>Parent Category</label>
      <select name="category_id" class="form-control" required>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>">[<?= e($c['type']) ?>] <?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label>Subcategory Name</label><input name="name" class="form-control" required></div>
    <button type="submit" class="btn btn-dark btn-sm">Add Subcategory</button>
  </form>
</div>

<div class="table-wrap">
  <table>
    <thead><tr><th>Type</th><th>Name</th><th>Slug</th><th>Order</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($categories as $c): ?>
        <tr>
          <td><span class="badge badge-confirmed"><?= e($c['type']) ?></span></td>
          <td><strong><?= e($c['name']) ?></strong></td>
          <td><?= e($c['slug']) ?></td>
          <td><?= (int)$c['sort_order'] ?></td>
          <td>
            <form action="/admin/categories/delete" method="POST" onsubmit="return confirm('Delete this category?')">
              <?= CSRF::field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <button type="submit" class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
