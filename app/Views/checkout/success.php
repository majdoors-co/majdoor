<div style="max-width:560px;margin:60px auto;text-align:center;background:#f0fdf4;padding:40px 28px;border-radius:18px;border:1px solid #bbf7d0;">
  <div style="font-size:3rem;margin-bottom:8px;">✅</div>
  <h1 style="margin:0 0 8px;color:#15803d;">Order Confirmed!</h1>
  <p style="margin:0 0 18px;color:#475569;">Your order <strong><?= e($order['order_number']) ?></strong> has been placed successfully.</p>
  <div style="background:#fff;padding:14px;border-radius:10px;margin-bottom:22px;font-size:0.9rem;">
    Amount: <strong><?= money($order['total_amount']) ?></strong> · Payment: <strong style="text-transform:uppercase;"><?= e($order['payment_method']) ?></strong>
  </div>
  <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
    <a href="/account/orders" class="btn btn-primary">Track Order</a>
    <a href="/" class="btn btn-outline">Continue Shopping</a>
  </div>
</div>
