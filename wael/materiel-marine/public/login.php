<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/helpers.php';
require_once __DIR__ . '/../src/auth.php';
require_once __DIR__ . '/../src/csrf.php';

if (auth_is_logged_in()) {
  redirect(base_url('index.php'));
}

require __DIR__ . '/partials/header.php';
?>

<div class="container">
  <section class="card panel" style="max-width:520px; margin:0 auto">
    <h2>Login</h2>
    <form method="post" action="<?= e(base_url('api/auth_login.php')) ?>" data-validate>
      <?= csrf_field() ?>
      <label>
        Email
        <input type="email" name="email" placeholder="you@example.com" data-required>
      </label>
      <label>
        Password
        <input type="password" name="password" placeholder="••••••••" data-required>
      </label>
      <button class="btn btn-primary" type="submit">Login</button>
      <div class="help">No account? <a href="<?= e(base_url('register.php')) ?>">Create one</a>.</div>
    </form>
  </section>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>

