<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/helpers.php';

$category = isset($_GET['category']) ? trim((string)$_GET['category']) : '';
$q = isset($_GET['q']) ? trim((string)$_GET['q']) : '';

$cats = db_query_all('SELECT name FROM categories ORDER BY name ASC');

$where = [];
$params = [];
if ($category !== '') {
  $where[] = 'category = :category';
  $params[':category'] = $category;
}
if ($q !== '') {
  $where[] = '(LOWER(name) LIKE LOWER(:q) OR LOWER(description) LIKE LOWER(:q))';
  $params[':q'] = '%' . $q . '%';
}
$sql = 'SELECT id, name, description, price, stock, category, image FROM products';
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
$sql .= ' ORDER BY created_at DESC';

$products = db_query_all($sql, $params);

require __DIR__ . '/partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <div class="grid">
      <div class="col-8">
        <h2>Products</h2>
        <div class="muted">Browse by category, search, and add items to your cart.</div>
      </div>
      <div class="col-4">
        <form method="get" action="<?= e(base_url('products.php')) ?>">
          <label>
            Search
            <input type="text" name="q" value="<?= e($q) ?>" placeholder="e.g. jacket, GPS, oil">
          </label>
          <?php if ($category !== ''): ?>
            <input type="hidden" name="category" value="<?= e($category) ?>">
          <?php endif; ?>
          <button class="btn btn-primary" type="submit">Search</button>
        </form>
      </div>
    </div>

    <div class="filters" style="margin-top:14px">
      <a class="pill <?= $category === '' ? 'active' : '' ?>" href="<?= e(base_url('products.php')) ?>">All</a>
      <?php foreach ($cats as $c): $name = (string)$c['name']; ?>
        <a class="pill <?= $category === $name ? 'active' : '' ?>" href="<?= e(base_url('products.php?category=' . urlencode($name))) ?>"><?= e($name) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="products">
      <?php if (!$products): ?>
        <div class="muted">No products found.</div>
      <?php endif; ?>

      <?php foreach ($products as $p): ?>
        <article class="card product-card">
          <a class="product-img" href="<?= e(base_url('product.php?id=' . (int)$p['id'])) ?>">
            <?php $img = product_image((string)($p['image'] ?? ''), (string)($p['category'] ?? ''), (int)($p['id'] ?? 0)); ?>
            <img src="<?= e(base_url($img)) ?>" alt="<?= e((string)$p['name']) ?>">
          </a>
          <div>
            <h3 class="product-title">
              <a href="<?= e(base_url('product.php?id=' . (int)$p['id'])) ?>"><?= e((string)$p['name']) ?></a>
            </h3>
            <div class="kv">
              <span><?= e((string)$p['category']) ?></span>
              <span>Stock: <strong><?= (int)$p['stock'] ?></strong></span>
            </div>
          </div>
          <div class="product-meta">
            <div class="price">$<?= number_format((float)$p['price'], 2) ?></div>
            <div class="actions">
              <a class="btn btn-sm" href="<?= e(base_url('product.php?id=' . (int)$p['id'])) ?>">Details</a>
              <button
                class="btn btn-sm btn-primary"
                type="button"
                data-add-to-cart
                data-product-id="<?= (int)$p['id'] ?>"
                data-product-name="<?= e((string)$p['name']) ?>"
                data-product-price="<?= e((string)$p['price']) ?>"
                data-product-image="<?= e(base_url($img)) ?>"
              >Add</button>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>

