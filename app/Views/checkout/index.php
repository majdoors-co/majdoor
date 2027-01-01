<div style="margin:28px 0;">
  <h1 style="margin:0 0 18px;">Checkout</h1>
  <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:28px;align-items:start;">
    <form action="/checkout" method="POST" style="background:#fff;border:1px solid #e2e8f0;padding:24px;border-radius:14px;">
      <?= CSRF::field() ?>
      <h3 style="margin:0 0 14px;">Delivery / Service Address</h3>
      <?php $u = Auth::user(); ?>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
        <div class="form-group">
          <label>Full Name *</label>
          <input name="delivery_name" class="form-control" required value="<?= e($u['full_name'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label>Mobile Number *</label>
          <input name="delivery_mobile" class="form-control" required value="<?= e($u['mobile'] ?? '') ?>">
        </div>
      </div>
      <div class="form-group">
        <label>Complete Street / Site Address *</label>
        <input name="delivery_address" class="form-control" required placeholder="House/Plot No., Street, Landmark">
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px;">
        <div class="form-group"><label>City *</label><input name="delivery_city" class="form-control" value="Patna" required></div>
        <div class="form-group"><label>State *</label><input name="delivery_state" class="form-control" value="Bihar" required></div>
        <div class="form-group"><label>Pincode *</label><input name="delivery_pincode" class="form-control" maxlength="6" value="<?= e($cart['pincode']) ?>" required></div>
      </div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
        <div class="form-group"><label>Preferred Service Date (optional)</label><input type="date" name="service_date" class="form-control"></div>
        <div class="form-group">
          <label>Time Slot</label>
          <select name="service_slot" class="form-control">
            <option value="">Immediate / Standard</option>
            <option>8:00 AM - 12:00 PM</option>
            <option>12:00 PM - 4:00 PM</option>
            <option>4:00 PM - 7:00 PM</option>
          </select>
        </div>
      </div>
      <div class="form-group">
        <label>Payment Method</label>
        <select name="payment_method" class="form-control">
          <option value="cod">Cash on Delivery / Pay at Site</option>
          <option value="upi">UPI on Delivery</option>
          <option value="online">Online Payment</option>
        </select>
      </div>
      <div class="form-group">
        <label>Order Notes (optional)</label>
        <input name="notes" class="form-control" placeholder="Call before arriving, gate instructions, etc.">
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;font-size:1rem;">Place Order · <?= money($cart['total']) ?></button>
    </form>

    <aside style="background:#f8fafc;padding:22px;border-radius:14px;">
      <h3 style="margin:0 0 14px;">Order Summary (<?= (int)$cart['count'] ?>)</h3>
      <?php foreach ($cart['items'] as $it): ?>
        <div style="display:flex;justify-content:space-between;gap:10px;padding:8px 0;border-bottom:1px solid #e2e8f0;font-size:0.88rem;">
          <span><?= e($it['title']) ?> × <?= (int)$it['quantity'] ?></span>
          <strong><?= money($it['line_total']) ?></strong>
        </div>
      <?php endforeach; ?>
      <div class="bill-row" style="margin-top:12px;"><span>Subtotal</span><span><?= money($cart['subtotal']) ?></span></div>
      <div class="bill-row"><span>Delivery Fee</span><span><?= $cart['delivery_fee'] > 0 ? money($cart['delivery_fee']) : 'FREE' ?></span></div>
      <div class="bill-row"><span>Discount</span><span>-<?= money($cart['discount']) ?></span></div>
      <div class="bill-row total"><span>Total Payable</span><span><?= money($cart['total']) ?></span></div>
    </aside>
  </div>
</div>
