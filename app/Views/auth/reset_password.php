<div class="form-card">
  <h1 style="margin:0 0 6px;font-size:1.5rem;">Reset Password with OTP</h1>
  <p style="margin:0 0 22px;color:#64748b;font-size:0.9rem;">
    Enter the 6-digit OTP sent to <strong><?= e($email ?? '') ?></strong> and set a new password.
  </p>

  <form action="/reset-password" method="POST">
    <?= CSRF::field() ?>
    <input type="hidden" name="email" value="<?= e($email ?? '') ?>">
    <div class="form-group">
      <label for="otp">6-Digit OTP</label>
      <input type="text" id="otp" name="otp" class="form-control" required maxlength="6" pattern="[0-9]{6}" placeholder="123456" style="font-size:1.2rem;letter-spacing:0.25em;text-align:center;font-weight:700;">
    </div>
    <div class="form-group">
      <label for="password">New Password (min 6 chars)</label>
      <input type="password" id="password" name="password" class="form-control" required minlength="6" placeholder="••••••••">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">Update Password & Login</button>
  </form>
</div>
