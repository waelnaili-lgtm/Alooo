<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/csrf.php';

$user = auth_user();
$isAdmin = auth_is_admin();
$flashError = flash_get('error');
$flashSuccess = flash_get('success');
$isIndex = (basename((string)($_SERVER['SCRIPT_NAME'] ?? '')) === 'index.php');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e(app_config()['name'] ?? 'Matériel Marine') ?></title>
  <link rel="stylesheet" href="<?= e(base_url('assets/css/styles.css')) ?>" />
  <script defer src="<?= e(base_url('assets/js/cart.js')) ?>"></script>
  <script defer src="<?= e(base_url('assets/js/app.js')) ?>"></script>
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <a class="brand" href="<?= e(base_url('index.php')) ?>">
        <span class="brand-mark">⚓</span>
        <span class="brand-name">Matériel Marine</span>
      </a>

      <nav class="nav" aria-label="Primary">
        <a href="<?= e($isIndex ? '#home' : base_url('index.php')) ?>">Home</a>
        <a href="<?= e($isIndex ? '#products' : base_url('products.php')) ?>">Products</a>
        <a href="<?= e($isIndex ? '#categories' : base_url('products.php?category=Safety')) ?>">Categories</a>
        <a href="<?= e($isIndex ? '#about' : base_url('about.php')) ?>">About</a>
        <a href="<?= e($isIndex ? '#contact' : base_url('contact.php')) ?>">Contact</a>
        <?php if ($user): ?>
          <a href="<?= e(base_url('cart.php')) ?>" class="nav-cart">
            Cart <span class="badge" data-cart-count>0</span>
          </a>
          <?php if ($isAdmin): ?>
            <a href="<?= e(base_url('admin/index.php')) ?>">Admin</a>
          <?php endif; ?>
          <form class="nav-inline" method="post" action="<?= e(base_url('api/auth_logout.php')) ?>">
            <?= csrf_field() ?>
            <button type="submit" class="linklike">Logout (<?= e($user['name'] ?? '') ?>)</button>
          </form>
        <?php else: ?>
          <a href="<?= e(base_url('cart.php')) ?>" class="nav-cart">
            Cart <span class="badge" data-cart-count>0</span>
          </a>
          <a href="<?= e($isIndex ? '#account' : base_url('login.php')) ?>">Login</a>
          <a class="btn btn-sm" href="<?= e($isIndex ? '#account' : base_url('register.php')) ?>">Register</a>
        <?php endif; ?>
      </nav>

      <button class="nav-toggle" type="button" aria-label="Toggle menu" data-nav-toggle>Menu</button>
    </div>
  </header>

  <?php if ($flashError): ?>
    <div class="container flash flash-error" role="alert"><?= e($flashError) ?></div>
  <?php endif; ?>
  <?php if ($flashSuccess): ?>
    <div class="container flash flash-success" role="status"><?= e($flashSuccess) ?></div>
  <?php endif; ?>

  <main class="site-main">

