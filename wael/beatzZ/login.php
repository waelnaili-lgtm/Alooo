<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
start_session();

if (is_logged_in()) {
    header('Location: /wael/beatzZ/index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $u = trim((string)($_POST['username'] ?? ''));
    $p = (string)($_POST['password'] ?? '');

    $okUser = ($u === USER_USERNAME && $p === USER_PASSWORD);
    $okAdmin = ($u === ADMIN_USERNAME && $p === ADMIN_PASSWORD);

    if ($okUser || $okAdmin) {
        $_SESSION['username'] = $u;
        $_SESSION['role'] = $okAdmin ? 'admin' : 'user';
        flash_set('ok', 'Welcome, ' . $u . '!');
        header('Location: ' . ($okAdmin ? '/wael/beatzZ/admin/index.php' : '/wael/beatzZ/index.php'));
        exit;
    }

    $error = 'Invalid username or password.';
}

require __DIR__ . '/partials/header.php';
?>

<section class="card" style="max-width:560px; margin:0 auto">
  <div class="pill">Login</div>
  <h1 class="title" style="margin-top:8px">Sign in</h1>
  <p class="subtitle">Use the demo credentials shown on the products page.</p>

  <?php if ($error): ?>
    <div class="flash err"><?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" style="margin-top:8px">
    <?= csrf_field() ?>
    <label>Username</label>
    <input name="username" autocomplete="username" required />
    <label>Password</label>
    <input name="password" type="password" autocomplete="current-password" required />
    <div class="row" style="margin-top:12px">
      <button class="btn primary" type="submit">Login</button>
      <a class="btn" href="/wael/beatzZ/index.php">Back</a>
    </div>
  </form>
</section>

<?php require __DIR__ . '/partials/footer.php'; ?>

