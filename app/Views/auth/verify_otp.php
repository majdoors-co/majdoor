<div class="form-card">
  <h1 style="margin:0 0 6px;font-size:1.5rem;">Verify Email OTP</h1>
  <p style="margin:0 0 22px;color:#64748b;font-size:0.9rem;">
    Enter the 6-digit OTP sent to <strong><?= e($email ?? '') ?></strong>.
  </p>

  <form action="/verify-otp" method="POST">
    <?= CSRF::field() ?>
    <input type="hidden" name="email" value="<?= e($email ?? '') ?>">
    <div class="form-group">
      <label for="otp">6-Digit OTP</label>
      <input type="text" id="otp" name="otp" class="form-control" required maxlength="6" pattern="[0-9]{6}" placeholder="123456" style="font-size:1.25rem;letter-spacing:0.25em;text-align:center;font-weight:700;">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">Verify & Continue</button>
  </form>

  <form action="/otp/resend" method="POST" style="margin-top:14px;text-align:center;">
    <?= CSRF::field() ?>
    <input type="hidden" name="email" value="<?= e($email ?? '') ?>">
    <input type="hidden" name="purpose" value="register">
    <button type="submit" style="border:0;background:transparent;color:#ea580c;font-weight:600;cursor:pointer;font-size:0.86rem;">Resend OTP</button>
  </form>
</div>
