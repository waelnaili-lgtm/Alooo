<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';

$products = [];
$dbError = null;

try {
    $products = db_all('SELECT id, name, image, price_tnd, stock, sold FROM products ORDER BY created_at DESC, id DESC');
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

require __DIR__ . '/partials/header.php';
?>

<section class="card">
  <div class="pill">Catalog</div>
  <h1 class="title" style="margin-top:8px">All products</h1>
  <p class="subtitle">Prices in Tunisian Dinar (TND).</p>
</section>

<?php if ($dbError): ?>
  <section class="card" style="margin-top:14px">
    <h2 style="margin:0 0 8px 0">Database not ready</h2>
    <div class="muted">Import <code>beatzZ/install.sql</code> in phpMyAdmin and refresh.</div>
    <div class="muted" style="margin-top:10px"><small><?= e($dbError) ?></small></div>
  </section>
<?php else: ?>
  <section class="card" style="margin-top:14px">
    <div class="row">
      <h2 style="margin:0">Instruments</h2>
      <span class="muted"><?= count($products) ?> items</span>
    </div>
    <div class="products">
      <?php foreach ($products as $p): ?>
        <?php
          $img = (string)($p['image'] ?? 'instrument.svg');
          $imgPath = '/wael/beatzZ/assets/images/' . rawurlencode($img);
        ?>
        <article class="product">
          <img src="<?= e($imgPath) ?>" alt="<?= e((string)$p['name']) ?>" style="width:100%; height:110px; object-fit:cover; border-radius:12px; border:1px solid rgba(31,47,85,.9)" />
          <div style="font-weight:800; font-size:16px"><?= e((string)$p['name']) ?></div>
          <div class="row">
            <div class="price"><?= e(currency_tnd((float)$p['price_tnd'])) ?></div>
            <div class="pill">Stock: <strong><?= (int)$p['stock'] ?></strong></div>
          </div>
          <div class="muted">Sold: <?= (int)$p['sold'] ?></div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>

