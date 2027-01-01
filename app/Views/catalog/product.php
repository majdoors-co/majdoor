<?php
$pct = ($product['mrp'] > $product['selling_price'] && $product['mrp'] > 0) ? round((($product['mrp'] - $product['selling_price']) / $product['mrp']) * 100) : 0;
?>
<div style="margin:24px 0;">
  <a href="/" style="font-size:0.82rem;color:#64748b;">Home</a> /
  <a href="/category/<?= e($product['category_slug']) ?>" style="font-size:0.82rem;color:#64748b;"><?= e($product['category_name']) ?></a> /
  <span style="font-size:0.82rem;"><?= e($product['title']) ?></span>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(300px,1fr));gap:36px;align-items:start;">
  <div style="background:#f8fafc;border-radius:16px;min-height:320px;display:grid;place-items:center;padding:24px;">
    <?php if (!empty($product['image_url'])): ?>
      <img src="<?= e($product['image_url']) ?>" alt="<?= e($product['title']) ?>" style="max-height:320px;border-radius:12px;">
    <?php else: ?>
      <div style="font-size:1.5rem;font-weight:800;color:#94a3b8;"><?= e($product['brand'] ?: 'Majdoors') ?></div>
    <?php endif; ?>
  </div>

  <div>
    <div style="font-size:0.78rem;font-weight:700;color:#ea580c;text-transform:uppercase;letter-spacing:0.06em;"><?= e($product['brand'] ?: 'Majdoors Verified') ?></div>
    <h1 style="margin:6px 0 8px;font-size:1.75rem;line-height:1.2;"><?= e($product['title']) ?></h1>
    <div style="font-size:0.86rem;color:#64748b;margin-bottom:18px;">Unit: <?= e($product['unit']) ?> · SKU: <?= e($product['sku']) ?> · GST <?= (float)$product['gst_percent'] ?>%</div>

    <div style="display:flex;align-items:baseline;gap:12px;margin-bottom:20px;">
      <span style="font-size:2rem;font-weight:900;"><?= money($product['selling_price']) ?></span>
      <?php if ($pct > 0): ?>
        <span style="font-size:1rem;color:#64748b;text-decoration:line-through;"><?= money($product['mrp']) ?></span>
        <span class="badge badge-delivered"><?= (int)$pct ?>% OFF</span>
      <?php endif; ?>
    </div>

    <p style="color:#475569;margin:0 0 24px;"><?= e($product['short_description'] ?: $product['description']) ?></p>

    <div style="display:flex;gap:12px;align-items:center;">
      <div data-cart-control data-type="product" data-id="<?= (int)$product['id'] ?>">
        <button type="button" class="btn btn-primary" data-add-item data-type="product" data-id="<?= (int)$product['id'] ?>" style="padding:12px 32px;">Add to Cart</button>
      </div>
      <span style="font-size:0.84rem;color:#15803d;font-weight:600;"><?= (int)$product['stock_qty'] > 0 ? 'In Stock (' . (int)$product['stock_qty'] . ' left)' : 'Out of Stock' ?></span>
    </div>
  </div>
</div>

<?php if (!empty($related)): ?>
  <section class="section">
    <div class="section-head"><h2>Related Products</h2></div>
    <div class="product-grid">
      <?php foreach ($related as $p): ?>
        <article class="p-card">
          <a href="/product/<?= e($p['slug']) ?>" class="p-img"><span><?= e($p['brand'] ?: 'Majdoors') ?></span></a>
          <div class="p-unit"><?= e($p['unit']) ?></div>
          <a href="/product/<?= e($p['slug']) ?>" class="p-title"><?= e($p['title']) ?></a>
          <div class="p-foot">
            <span class="p-price"><?= money($p['selling_price']) ?></span>
            <div data-cart-control data-type="product" data-id="<?= (int)$p['id'] ?>">
              <button type="button" class="add-btn" data-add-item data-type="product" data-id="<?= (int)$p['id'] ?>">ADD</button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>
