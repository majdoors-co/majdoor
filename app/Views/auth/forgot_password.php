<div class="form-card">
  <h1 style="margin:0 0 6px;font-size:1.5rem;">Forgot Password</h1>
  <p style="margin:0 0 22px;color:#64748b;font-size:0.9rem;">
    Enter your registered email (customer or admin). We'll send a 6-digit OTP to reset your password.
  </p>

  <form action="/forgot-password" method="POST">
    <?= CSRF::field() ?>
    <div class="form-group">
      <label for="email">Registered Email</label>
      <input type="email" id="email" name="email" class="form-control" required placeholder="you@example.com">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">Send Reset OTP</button>
  </form>

  <p style="text-align:center;margin:18px 0 0;font-size:0.88rem;color:#64748b;">
    Remembered it? <a href="/login" style="color:#ea580c;font-weight:700;">Back to Login</a>
  </p>
</div>
