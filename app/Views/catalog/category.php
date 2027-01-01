<div style="margin:24px 0 18px;">
  <a href="/" style="font-size:0.82rem;color:#64748b;">Home</a> / <strong style="font-size:0.82rem;"><?= e($category['name']) ?></strong>
  <h1 style="margin:8px 0 4px;font-size:1.6rem;"><?= e($category['name']) ?></h1>
  <p style="margin:0;color:#64748b;font-size:0.9rem;"><?= e($category['description']) ?></p>
</div>

<?php if (!empty($subcategories)): ?>
  <div class="cat-nav-list" style="margin-bottom:18px;">
    <a href="/category/<?= e($category['slug']) ?>" class="cat-pill <?= $activeSubSlug === '' ? 'active' : '' ?>">All</a>
    <?php foreach ($subcategories as $sub): ?>
      <a href="/category/<?= e($category['slug']) ?>?sub=<?= e($sub['slug']) ?>" class="cat-pill <?= $activeSubSlug === $sub['slug'] ? 'active' : '' ?>"><?= e($sub['name']) ?></a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
  <span style="font-size:0.86rem;color:#64748b;"><?= count($products) ?> products</span>
  <form method="GET" style="display:flex;gap:8px;align-items:center;">
    <?php if ($activeSubSlug !== ''): ?><input type="hidden" name="sub" value="<?= e($activeSubSlug) ?>"><?php endif; ?>
    <select name="sort" class="form-control" style="padding:6px 10px;width:auto;" onchange="this.form.submit()">
      <option value="popular" <?= $sort === 'popular' ? 'selected' : '' ?>>Popular</option>
      <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
      <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
      <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest</option>
    </select>
  </form>
</div>

<?php if (empty($products)): ?>
  <div style="padding:56px 20px;text-align:center;background:#f8fafc;border-radius:12px;color:#64748b;">
    No products found in this subcategory yet.
  </div>
<?php else: ?>
  <div class="product-grid">
    <?php foreach ($products as $p):
      $pct = ($p['mrp'] > $p['selling_price'] && $p['mrp'] > 0) ? round((($p['mrp'] - $p['selling_price']) / $p['mrp']) * 100) : 0;
    ?>
      <article class="p-card">
        <a href="/product/<?= e($p['slug']) ?>" class="p-img">
          <?php if ($pct > 0): ?><span class="p-off"><?= (int)$pct ?>% OFF</span><?php endif; ?>
          <?php if (!empty($p['image_url'])): ?>
            <img src="<?= e($p['image_url']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
          <?php else: ?>
            <span><?= e($p['brand'] ?: 'Majdoors') ?></span>
          <?php endif; ?>
        </a>
        <div class="p-unit"><?= e($p['unit']) ?></div>
        <a href="/product/<?= e($p['slug']) ?>" class="p-title"><?= e($p['title']) ?></a>
        <div class="p-foot">
          <div>
            <span class="p-price"><?= money($p['selling_price']) ?></span>
            <?php if ($pct > 0): ?><span class="p-mrp"><?= money($p['mrp']) ?></span><?php endif; ?>
          </div>
          <div data-cart-control data-type="product" data-id="<?= (int)$p['id'] ?>">
            <button type="button" class="add-btn" data-add-item data-type="product" data-id="<?= (int)$p['id'] ?>">ADD</button>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
