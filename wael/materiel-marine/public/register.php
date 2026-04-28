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
  <section class="card panel" style="max-width:560px; margin:0 auto">
    <h2>Register</h2>
    <form method="post" action="<?= e(base_url('api/auth_register.php')) ?>" data-validate>
      <?= csrf_field() ?>
      <label>
        Full name
        <input type="text" name="name" placeholder="Your name" data-required>
      </label>
      <label>
        Email
        <input type="email" name="email" placeholder="you@example.com" data-required>
      </label>
      <label>
        Password
        <input type="password" name="password" placeholder="Min 6 characters" data-required>
      </label>
      <button class="btn btn-primary" type="submit">Create account</button>
      <div class="help">Already have an account? <a href="<?= e(base_url('login.php')) ?>">Login</a>.</div>
    </form>
  </section>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>

