<div style="margin:24px 0 18px;">
  <h1 style="margin:0 0 4px;">Search results for "<?= e($query) ?>"</h1>
  <p style="margin:0;color:#64748b;"><?= count($products) ?> products · <?= count($services) ?> services</p>
</div>

<?php if (!empty($products)): ?>
  <section class="section">
    <h2 style="font-size:1.2rem;margin-bottom:14px;">Products</h2>
    <div class="product-grid">
      <?php foreach ($products as $p): ?>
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

<?php if (!empty($services)): ?>
  <section class="section">
    <h2 style="font-size:1.2rem;margin-bottom:14px;">Services</h2>
    <div class="service-grid">
      <?php foreach ($services as $s): ?>
        <article class="s-card">
          <h3><a href="/service/<?= e($s['slug']) ?>"><?= e($s['title']) ?></a></h3>
          <div class="s-meta">
            <strong><?= money($s['base_price']) ?> / <?= e($s['pricing_unit']) ?></strong>
            <div data-cart-control data-type="service" data-id="<?= (int)$s['id'] ?>">
              <button type="button" class="add-btn" data-add-item data-type="service" data-id="<?= (int)$s['id'] ?>">BOOK</button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>
