<div style="margin:24px 0;">
  <a href="/services" style="font-size:0.82rem;color:#64748b;">Services</a> /
  <a href="/services/<?= e($service['category_slug']) ?>" style="font-size:0.82rem;color:#64748b;"><?= e($service['category_name']) ?></a>
</div>

<div style="max-width:700px;background:#f8fafc;padding:32px;border-radius:16px;">
  <span style="font-size:0.76rem;font-weight:700;color:#ea580c;text-transform:uppercase;"><?= e($service['category_name']) ?></span>
  <h1 style="margin:8px 0 10px;font-size:1.8rem;"><?= e($service['title']) ?></h1>
  <div style="font-size:0.9rem;color:#475569;margin-bottom:20px;">Duration: <?= e($service['duration']) ?></div>
  <div style="font-size:1.9rem;font-weight:900;margin-bottom:16px;">
    <?= money($service['base_price']) ?> <span style="font-size:0.9rem;font-weight:500;color:#64748b;">/ <?= e($service['pricing_unit']) ?></span>
  </div>
  <p style="color:#475569;margin:0 0 24px;"><strong>What's included:</strong> <?= e($service['inclusions_text']) ?></p>
  <div data-cart-control data-type="service" data-id="<?= (int)$service['id'] ?>">
    <button type="button" class="btn btn-primary" data-add-item data-type="service" data-id="<?= (int)$service['id'] ?>" style="padding:12px 32px;">Book Service Now</button>
  </div>
</div>
