<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
  http_response_code(404);
  echo 'Product not found';
  exit;
}

$p = db_query_one('SELECT id, name, description, price, stock, category, image FROM products WHERE id = :id', [':id' => $id]);
if (!$p) {
  http_response_code(404);
  echo 'Product not found';
  exit;
}

require __DIR__ . '/partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <div class="grid">
      <div class="col-6">
        <div class="product-img">
          <?php $img = product_image((string)($p['image'] ?? ''), (string)($p['category'] ?? ''), (int)($p['id'] ?? 0)); ?>
          <img src="<?= e(base_url($img)) ?>" alt="<?= e((string)$p['name']) ?>">
        </div>
      </div>
      <div class="col-6">
        <h2 style="margin-top:0"><?= e((string)$p['name']) ?></h2>
        <div class="kv" style="margin-bottom:10px">
          <span>Category: <strong><?= e((string)$p['category']) ?></strong></span>
          <span>Stock: <strong><?= (int)$p['stock'] ?></strong></span>
        </div>
        <div class="price" style="font-size:28px; margin-bottom:10px">$<?= number_format((float)$p['price'], 2) ?></div>
        <p class="muted" style="margin-top:0"><?= e((string)$p['description']) ?></p>

        <div class="actions" style="margin-top:14px; align-items:center">
          <label style="max-width:160px">
            Quantity
            <input type="number" min="1" max="99" value="1" data-qty>
          </label>
          <button
            class="btn btn-primary"
            type="button"
            data-add-to-cart
            data-product-id="<?= (int)$p['id'] ?>"
            data-product-name="<?= e((string)$p['name']) ?>"
            data-product-price="<?= e((string)$p['price']) ?>"
            data-product-image="<?= e(base_url($img)) ?>"
          >Add to cart</button>
          <a class="btn" href="<?= e(base_url('cart.php')) ?>">Go to cart</a>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>

