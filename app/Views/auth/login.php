<div class="form-card">
  <h1 style="margin:0 0 6px;font-size:1.5rem;">Sign In to Majdoors</h1>
  <p style="margin:0 0 22px;color:#64748b;font-size:0.9rem;">Access your orders, bookings, or admin dashboard from one unified portal.</p>

  <form action="/login" method="POST">
    <?= CSRF::field() ?>
    <input type="hidden" name="next" value="<?= e($next ?? '') ?>">
    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" class="form-control" required placeholder="you@example.com">
    </div>
    <div class="form-group">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
        <label for="password" style="margin:0;">Password</label>
        <a href="/forgot-password" style="font-size:0.8rem;color:#ea580c;font-weight:600;">Forgot Password?</a>
      </div>
      <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">Sign In</button>
  </form>

  <p style="text-align:center;margin:18px 0 0;font-size:0.88rem;color:#64748b;">
    New to Majdoors? <a href="/register" style="color:#ea580c;font-weight:700;">Create an account</a>
  </p>
</div>
