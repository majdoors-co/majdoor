<h1 style="margin:0 0 18px;">Site Settings</h1>
<form action="/admin/settings" method="POST" class="stat-card" style="max-width:640px;">
  <?= CSRF::field() ?>
  <?php
  $fields = [
    'brand_name' => 'Brand Name',
    'tagline' => 'Tagline',
    'support_phone' => 'Support Phone',
    'support_email' => 'Support Email',
    'whatsapp_number' => 'WhatsApp Number (with 91)',
    'business_address' => 'Business Address',
    'gstin' => 'GSTIN',
    'meta_title' => 'Default Meta Title',
    'meta_description' => 'Default Meta Description',
  ];
  foreach ($fields as $k => $label): ?>
    <div class="form-group">
      <label><?= e($label) ?></label>
      <input name="<?= e($k) ?>" class="form-control" value="<?= e($settings[$k] ?? '') ?>">
    </div>
  <?php endforeach; ?>
  <button type="submit" class="btn btn-primary">Save Settings</button>
</form>
