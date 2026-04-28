<?php
declare(strict_types=1);

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../helpers.php';

require_admin();

// Actions: add_product, register_sale
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();
    $action = (string)($_POST['action'] ?? '');

    try {
        if ($action === 'add_product') {
            $name = trim((string)($_POST['name'] ?? ''));
            $price = (float)($_POST['price_tnd'] ?? 0);
            $stock = (int)($_POST['stock'] ?? 0);

            if ($name === '' || $price <= 0 || $stock < 0) {
                throw new RuntimeException('Please provide valid product name, price, and stock.');
            }

            db_exec(
                'INSERT INTO products (name, price_tnd, stock) VALUES (:n, :p, :s)',
                [':n' => $name, ':p' => $price, ':s' => $stock]
            );
            flash_set('ok', 'Product added.');
        } elseif ($action === 'register_sale') {
            $id = (int)($_POST['product_id'] ?? 0);
            $qty = (int)($_POST['qty'] ?? 0);
            if ($id <= 0 || $qty <= 0) {
                throw new RuntimeException('Please select a product and a valid quantity.');
            }

            db()->beginTransaction();
            $p = db_one('SELECT id, stock FROM products WHERE id = :id FOR UPDATE', [':id' => $id]);
            if (!$p) {
                throw new RuntimeException('Product not found.');
            }
            $stock = (int)$p['stock'];
            if ($qty > $stock) {
                throw new RuntimeException('Not enough stock. Available: ' . $stock);
            }

            db_exec(
                'UPDATE products SET stock = stock - :q, sold = sold + :q WHERE id = :id',
                [':q' => $qty, ':id' => $id]
            );
            db()->commit();
            flash_set('ok', 'Sale registered.');
        } else {
            throw new RuntimeException('Unknown action.');
        }
    } catch (Throwable $e) {
        if (db()->inTransaction()) {
            db()->rollBack();
        }
        flash_set('err', $e->getMessage());
    }

    header('Location: /wael/beatzZ/admin/index.php');
    exit;
}

$products = [];
$totals = ['products' => 0, 'sold' => 0, 'revenue' => 0.0, 'stock' => 0];

try {
    $products = db_all('SELECT id, name, image, price_tnd, stock, sold FROM products ORDER BY created_at DESC, id DESC');
    $totals['products'] = count($products);
    foreach ($products as $p) {
        $totals['sold'] += (int)$p['sold'];
        $totals['stock'] += (int)$p['stock'];
        $totals['revenue'] += ((float)$p['price_tnd']) * ((int)$p['sold']);
    }
} catch (Throwable $e) {
    flash_set('err', 'Database not ready. Import install.sql first.');
    header('Location: /wael/beatzZ/index.php');
    exit;
}

require __DIR__ . '/../partials/header.php';
?>

<section class="card">
  <div class="pill">Admin</div>
  <h1 class="title" style="margin-top:8px">Dashboard</h1>
  <p class="subtitle">Add products and register sales (updates stock + sold).</p>
</section>

<section class="kpi" style="margin-top:14px">
  <div class="card">
    <div class="muted">Products</div>
    <div class="big"><?= (int)$totals['products'] ?></div>
  </div>
  <div class="card">
    <div class="muted">Total sold</div>
    <div class="big"><?= (int)$totals['sold'] ?></div>
  </div>
  <div class="card">
    <div class="muted">Revenue</div>
    <div class="big"><?= e(currency_tnd((float)$totals['revenue'])) ?></div>
  </div>
</section>

<section class="card" style="margin-top:14px">
  <div class="grid cols-2">
    <div class="card">
      <h2 style="margin:0 0 8px 0">Add product</h2>
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add_product" />
        <label>Name</label>
        <input name="name" required placeholder="Electric Guitar" />
        <label>Price (TND)</label>
        <input name="price_tnd" type="number" step="0.01" min="0" required placeholder="999.00" />
        <label>Stock</label>
        <input name="stock" type="number" step="1" min="0" required placeholder="10" />
        <div class="row" style="margin-top:12px">
          <button class="btn primary" type="submit">Add</button>
        </div>
      </form>
    </div>

    <div class="card">
      <h2 style="margin:0 0 8px 0">Register sale</h2>
      <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="register_sale" />
        <label>Product</label>
        <select name="product_id" required>
          <option value="">Select...</option>
          <?php foreach ($products as $p): ?>
            <option value="<?= (int)$p['id'] ?>">
              #<?= (int)$p['id'] ?> — <?= e((string)$p['name']) ?> (Stock <?= (int)$p['stock'] ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <label>Quantity</label>
        <input name="qty" type="number" step="1" min="1" required placeholder="1" />
        <div class="row" style="margin-top:12px">
          <button class="btn primary" type="submit">Register</button>
        </div>
      </form>
    </div>
  </div>
</section>

<section class="card" style="margin-top:14px">
  <div class="row">
    <h2 style="margin:0">Products table</h2>
    <span class="muted">Stock total: <?= (int)$totals['stock'] ?></span>
  </div>
  <div class="products" style="grid-template-columns: repeat(1, minmax(0, 1fr)); margin-top:12px">
    <?php foreach ($products as $p): ?>
      <?php
        $img = (string)($p['image'] ?? 'instrument.svg');
        $imgPath = '/wael/beatzZ/assets/images/' . rawurlencode($img);
      ?>
      <article class="product" style="min-height:auto">
        <div class="row">
          <div><strong>#<?= (int)$p['id'] ?></strong> — <?= e((string)$p['name']) ?></div>
          <div class="pill"><?= e(currency_tnd((float)$p['price_tnd'])) ?></div>
        </div>
        <img src="<?= e($imgPath) ?>" alt="<?= e((string)$p['name']) ?>" style="width:100%; height:120px; object-fit:cover; border-radius:12px; border:1px solid rgba(31,47,85,.9)" />
        <div class="row">
          <div class="muted">Stock: <strong><?= (int)$p['stock'] ?></strong></div>
          <div class="muted">Sold: <strong><?= (int)$p['sold'] ?></strong></div>
          <div class="muted">Revenue: <strong><?= e(currency_tnd(((float)$p['price_tnd']) * ((int)$p['sold']))) ?></strong></div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<?php require __DIR__ . '/../partials/footer.php'; ?>

