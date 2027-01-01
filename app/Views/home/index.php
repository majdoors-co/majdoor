<?php
$firstBanner = $banners[0] ?? ['title' => 'Building Materials Delivered in 2 Hours', 'subtitle' => 'Cement, TMT, plumbing, electricals, paints & hardware.', 'cta_label' => 'Shop Materials', 'cta_url' => '/category/building-construction-materials', 'badge_text' => 'FAST DELIVERY', 'bg_color' => '#0F172A'];
$secondBanner = $banners[1] ?? ['title' => 'Book Verified Majdoors & Mistris', 'subtitle' => 'Skilled masons, helpers, electricians, plumbers & painters.', 'cta_label' => 'Book Workforce', 'cta_url' => '/services/daily-skilled-workforce', 'badge_text' => 'VERIFIED PROS', 'bg_color' => '#1E293B'];
?>

<section class="hero-grid">
  <div class="hero-card" style="background: linear-gradient(90deg, rgba(15,23,42,0.88) 0%, rgba(15,23,42,0.55) 100%), url('/img/slider_materials.png') center/cover no-repeat;">
    <div>
      <span class="hero-badge"><?= e($firstBanner['badge_text'] ?: 'FAST DELIVERY') ?></span>
      <h1><?= e($firstBanner['title']) ?></h1>
      <p><?= e($firstBanner['subtitle']) ?></p>
    </div>
    <a href="<?= e($firstBanner['cta_url']) ?>" class="btn btn-primary" style="width:fit-content;"><?= e($firstBanner['cta_label']) ?> →</a>
  </div>

  <div class="hero-card" style="background: linear-gradient(135deg, rgba(234,88,12,0.88) 0%, rgba(194,65,12,0.72) 100%), url('/img/slider_services.png') center/cover no-repeat;">
    <div>
      <span class="hero-badge"><?= e($secondBanner['badge_text'] ?: 'VERIFIED PROS') ?></span>
      <h2><?= e($secondBanner['title']) ?></h2>
      <p><?= e($secondBanner['subtitle']) ?></p>
    </div>
    <a href="<?= e($secondBanner['cta_url']) ?>" class="btn btn-dark" style="width:fit-content;"><?= e($secondBanner['cta_label']) ?> →</a>
  </div>
</section>

<section class="section">
  <div class="section-head">
    <div>
      <h2>Shop by Material Category</h2>
      <p>Wholesale pricing with instant doorstep delivery.</p>
    </div>
  </div>
  <div class="cat-grid">
    <?php foreach ($productCats as $cat): ?>
      <a href="/category/<?= e($cat['slug']) ?>" class="cat-tile">
        <?php if (!empty($cat['image_url'])): ?>
          <img src="<?= e($cat['image_url']) ?>" alt="<?= e($cat['name']) ?>" style="width:100%;height:76px;object-fit:cover;border-radius:10px;margin-bottom:10px;" loading="lazy">
        <?php else: ?>
          <div class="cat-icon"><?= e(strtoupper(substr($cat['name'], 0, 1))) ?></div>
        <?php endif; ?>
        <h3><?= e($cat['name']) ?></h3>
      </a>
    <?php endforeach; ?>
  </div>
</section>

<section class="section">
  <div class="section-head">
    <div>
      <h2>Bestsellers & Fast Moving</h2>
      <p>Top ordered construction & home-improvement essentials.</p>
    </div>
    <a href="/category/building-construction-materials" class="section-link">View All →</a>
  </div>
  <div class="product-grid">
    <?php foreach ($bestsellers as $p):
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
</section>

<section class="section">
  <div class="section-head">
    <div>
      <h2>Book Skilled Workforce & Services</h2>
      <p>Verified Rajmistri, helpers, electricians, plumbers & painters at transparent daily rates.</p>
    </div>
    <a href="/services" class="section-link">All Services →</a>
  </div>
  <div class="service-grid">
    <?php foreach ($featuredServices as $s): ?>
      <article class="s-card">
        <div>
          <span style="font-size:0.72rem;font-weight:700;color:#ea580c;text-transform:uppercase;letter-spacing:0.05em;"><?= e($s['category_name']) ?></span>
          <h3><a href="/service/<?= e($s['slug']) ?>"><?= e($s['title']) ?></a></h3>
          <p><?= e($s['inclusions_text'] ?: $s['duration']) ?></p>
        </div>
        <div class="s-meta">
          <div>
            <strong style="font-size:1.05rem;"><?= money($s['base_price']) ?></strong>
            <span style="font-size:0.76rem;color:#64748b;">/ <?= e($s['pricing_unit']) ?></span>
          </div>
          <div data-cart-control data-type="service" data-id="<?= (int)$s['id'] ?>">
            <button type="button" class="add-btn" data-add-item data-type="service" data-id="<?= (int)$s['id'] ?>">BOOK</button>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
