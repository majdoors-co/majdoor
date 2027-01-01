<div style="margin:32px 0;max-width:860px;">
  <span style="font-size:0.78rem;font-weight:700;color:#ea580c;text-transform:uppercase;letter-spacing:0.06em;">Contact Us</span>
  <h1 style="margin:8px 0 10px;font-size:2rem;">Need Materials or Workers Urgently?</h1>
  <p style="color:#475569;margin:0 0 28px;">Call us directly or message us on WhatsApp for bulk orders, site visits, and workforce bookings.</p>

  <div class="stat-grid">
    <div class="stat-card">
      <div class="stat-label">Phone Support</div>
      <div style="font-size:1.2rem;font-weight:800;margin:6px 0;">
        <a href="tel:<?= e(preg_replace('/\s+/', '', get_setting('support_phone', '+919876543210'))) ?>" style="color:#ea580c;">
          📞 <?= e(get_setting('support_phone', '+91 98765 43210')) ?>
        </a>
      </div>
      <div style="font-size:0.84rem;color:#64748b;">Mon–Sun, 7:00 AM – 9:00 PM</div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Email</div>
      <div style="font-size:1.1rem;font-weight:800;margin:6px 0;">
        <a href="mailto:<?= e(get_setting('support_email', 'support@majdoors.com')) ?>" style="color:#0f172a;">
          ✉️ <?= e(get_setting('support_email', 'support@majdoors.com')) ?>
        </a>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-label">Office Address</div>
      <div style="font-size:0.9rem;color:#475569;margin-top:6px;">
        <?= e(get_setting('business_address', 'Main Road, Patna, Bihar 800001, India')) ?>
      </div>
    </div>
  </div>
</div>
