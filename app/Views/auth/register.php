<div class="form-card">
  <h1 style="margin:0 0 6px;font-size:1.5rem;">Create Account</h1>
  <p style="margin:0 0 22px;color:#64748b;font-size:0.9rem;">Fast material delivery & verified workforce booking.</p>

  <form action="/register" method="POST">
    <?= CSRF::field() ?>
    <div class="form-group">
      <label for="full_name">Full Name</label>
      <input type="text" id="full_name" name="full_name" class="form-control" required placeholder="Ravi Kumar">
    </div>
    <div class="form-group">
      <label for="mobile">Mobile Number</label>
      <input type="tel" id="mobile" name="mobile" class="form-control" required maxlength="10" placeholder="9876543210">
    </div>
    <div class="form-group">
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" class="form-control" required placeholder="you@example.com">
    </div>
    <div class="form-group">
      <label for="password">Password (min 6 characters)</label>
      <input type="password" id="password" name="password" class="form-control" required minlength="6" placeholder="••••••••">
    </div>
    <button type="submit" class="btn btn-primary" style="width:100%;padding:12px;">Create Account</button>
  </form>

  <p style="text-align:center;margin:18px 0 0;font-size:0.88rem;color:#64748b;">
    Already have an account? <a href="/login" style="color:#ea580c;font-weight:700;">Sign In</a>
  </p>
</div>
