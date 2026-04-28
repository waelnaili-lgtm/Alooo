<?php
declare(strict_types=1);

require_once __DIR__ . '/../helpers.php';
start_session();
$flash = flash_get();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e(APP_NAME) ?></title>
  <link rel="stylesheet" href="/wael/beatzZ/assets/styles.css" />
</head>
<body>
  <div class="nav">
    <div class="container nav-inner">
      <a class="brand" href="/wael/beatzZ/index.php">
        <span class="logo">B</span>
        <span><?= e(APP_NAME) ?></span>
      </a>
      <div class="nav-links">
        <a class="btn" href="/wael/beatzZ/index.php">Home</a>
        <a class="btn" href="/wael/beatzZ/products.php">Products</a>
        <?php if (!is_logged_in()): ?>
          <a class="btn primary" href="/wael/beatzZ/login.php">Login</a>
        <?php else: ?>
          <?php if (is_admin()): ?>
            <a class="btn primary" href="/wael/beatzZ/admin/index.php">Admin</a>
          <?php endif; ?>
          <a class="btn" href="/wael/beatzZ/logout.php">Logout</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <main class="container">
    <?php if ($flash): ?>
      <div class="flash <?= e($flash['type'] === 'ok' ? 'ok' : 'err') ?>">
        <?= e((string)($flash['msg'] ?? '')) ?>
      </div>
    <?php endif; ?>

