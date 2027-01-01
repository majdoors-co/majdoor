<div style="text-align:center;padding:80px 20px;">
  <div style="font-size:3.5rem;font-weight:900;color:#ea580c;"><?= (int)($code ?? 404) ?></div>
  <h1 style="margin:8px 0 10px;"><?= e($title ?? 'Page Not Found') ?></h1>
  <p style="color:#64748b;margin:0 0 24px;"><?= e($message ?? 'The page you are looking for does not exist.') ?></p>
  <a href="/" class="btn btn-primary">Go to Homepage</a>
</div>
