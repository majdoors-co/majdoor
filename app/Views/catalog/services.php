<div style="margin:24px 0 18px;">
  <h1 style="margin:0 0 6px;font-size:1.7rem;"><?= e($activeCategory['name'] ?? 'Book Skilled Workforce & Home Services') ?></h1>
  <p style="margin:0;color:#64748b;"><?= e($activeCategory['description'] ?? 'Verified masons, helpers, electricians, plumbers, painters & carpenters on demand.') ?></p>
</div>

<div class="cat-nav-list" style="margin-bottom:22px;">
  <a href="/services" class="cat-pill <?= !$activeCategory ? 'active' : '' ?>">All Services</a>
  <?php foreach ($categories as $c): ?>
    <a href="/services/<?= e($c['slug']) ?>" class="cat-pill <?= ($activeCategory && $activeCategory['id'] === $c['id']) ? 'active' : '' ?>"><?= e($c['name']) ?></a>
  <?php endforeach; ?>
</div>

<div class="service-grid">
  <?php foreach ($services as $s): ?>
    <article class="s-card">
      <div>
        <span style="font-size:0.72rem;font-weight:700;color:#ea580c;text-transform:uppercase;"><?= e($s['category_name']) ?></span>
        <h3><a href="/service/<?= e($s['slug']) ?>"><?= e($s['title']) ?></a></h3>
        <p><?= e($s['inclusions_text'] ?: $s['duration']) ?></p>
        <div style="font-size:0.78rem;color:#64748b;margin-top:8px;">⏱ <?= e($s['duration']) ?></div>
      </div>
      <div class="s-meta">
        <div>
          <strong style="font-size:1.1rem;"><?= money($s['base_price']) ?></strong>
          <span style="font-size:0.76rem;color:#64748b;">/ <?= e($s['pricing_unit']) ?></span>
        </div>
        <div data-cart-control data-type="service" data-id="<?= (int)$s['id'] ?>">
          <button type="button" class="add-btn" data-add-item data-type="service" data-id="<?= (int)$s['id'] ?>">BOOK</button>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
</div>
