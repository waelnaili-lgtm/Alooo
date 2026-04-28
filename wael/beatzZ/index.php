<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$products = [];
$dbError = null;

try {
    $products = db_all('SELECT id, name, image, price_tnd, stock, sold FROM products ORDER BY created_at DESC, id DESC LIMIT 6');
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

require __DIR__ . '/partials/header.php';
?>

<section class="card">
  <div class="grid cols-2">
    <div>
      <div class="pill">BeatzZ • Musical Instruments</div>
      <h1 class="title">Shop instruments with style.</h1>
      <p class="subtitle">First page with instrument pictures + prices (TND).</p>
      <div style="margin-top:12px" class="row">
        <a class="btn primary" href="/wael/beatzZ/products.php">Open catalog</a>
        <?php if (is_admin()): ?>
          <a class="btn" href="/wael/beatzZ/admin/index.php">Admin dashboard</a>
        <?php endif; ?>
      </div>
    </div>
    <div class="card">
      <div class="muted">Quick login (demo)</div>
      <div style="margin-top:10px" class="row">
        <div>
          <div><strong>User</strong>: <?= e(USER_USERNAME) ?> / <?= e(USER_PASSWORD) ?></div>
          <div><strong>Admin</strong>: <?= e(ADMIN_USERNAME) ?> / <?= e(ADMIN_PASSWORD) ?></div>
        </div>
        <a class="btn primary" href="/wael/beatzZ/login.php">Login</a>
      </div>
    </div>
  </div>
</section>

<?php if ($dbError): ?>
  <section class="card" style="margin-top:14px">
    <h2 style="margin:0 0 8px 0">Database not ready</h2>
    <div class="muted">
      Import <code>beatzZ/install.sql</code> in phpMyAdmin and refresh.
    </div>
    <div class="muted" style="margin-top:10px"><small><?= e($dbError) ?></small></div>
  </section>
<?php else: ?>
  <section class="card" style="margin-top:14px">
    <div class="row">
      <h2 style="margin:0">Featured instruments</h2>
      <a class="btn" href="/wael/beatzZ/products.php">See all</a>
    </div>
    <div class="products">
      <?php foreach ($products as $p): ?>
        <?php
          $img = (string)($p['image'] ?? 'instrument.svg');
          $imgPath = '/wael/beatzZ/assets/images/' . rawurlencode($img);
        ?>
        <article class="product">
          <img src="<?= e($imgPath) ?>" alt="<?= e((string)$p['name']) ?>" style="width:100%; height:110px; object-fit:cover; border-radius:12px; border:1px solid rgba(31,47,85,.9)" />
          <div class="row">
            <div class="pill">#<?= (int)$p['id'] ?></div>
            <div class="pill">Stock: <strong><?= (int)$p['stock'] ?></strong></div>
          </div>
          <div style="font-weight:800; font-size:16px"><?= e((string)$p['name']) ?></div>
          <div class="row">
            <div class="price"><?= e(currency_tnd((float)$p['price_tnd'])) ?></div>
            <div class="muted">Sold: <?= (int)$p['sold'] ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>

