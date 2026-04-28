<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/csrf.php';
require_once __DIR__ . '/../../src/validators.php';

auth_require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify_or_abort();
  $action = (string)($_POST['action'] ?? '');

  if ($action === 'create' || $action === 'update') {
    $id = to_int($_POST['id'] ?? 0, 0);
    $name = trim_str($_POST['name'] ?? '');
    $description = trim((string)($_POST['description'] ?? ''));
    $price = to_price($_POST['price'] ?? '0', 0.0);
    $stock = to_int($_POST['stock'] ?? 0, 0);
    $category = trim_str($_POST['category'] ?? '');
    $image = trim_str($_POST['image'] ?? 'assets/images/products/photos/life-jacket.jpg');

    if ($name === '' || $category === '') {
      flash_set('error', 'Name and category are required.');
      redirect(base_url('admin/products.php'));
    }

    if ($action === 'create') {
      $stmt = $pdo->prepare('INSERT INTO products (name, description, price, stock, category, image) VALUES (:n, :d, :p, :s, :c, :i)');
      $stmt->execute([':n'=>$name, ':d'=>$description, ':p'=>$price, ':s'=>$stock, ':c'=>$category, ':i'=>$image]);
      flash_set('success', 'Product created.');
      redirect(base_url('admin/products.php'));
    }

    if ($action === 'update') {
      $stmt = $pdo->prepare('UPDATE products SET name=:n, description=:d, price=:p, stock=:s, category=:c, image=:i, updated_at=NOW() WHERE id=:id');
      $stmt->execute([':n'=>$name, ':d'=>$description, ':p'=>$price, ':s'=>$stock, ':c'=>$category, ':i'=>$image, ':id'=>$id]);
      flash_set('success', 'Product updated.');
      redirect(base_url('admin/products.php'));
    }
  }

  if ($action === 'delete') {
    $id = to_int($_POST['id'] ?? 0, 0);
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    flash_set('success', 'Product deleted.');
    redirect(base_url('admin/products.php'));
  }
}

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$edit = null;
if ($editId > 0) {
  $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
  $stmt->execute([':id' => $editId]);
  $edit = $stmt->fetch();
}

$cats = db_query_all('SELECT name FROM categories ORDER BY name ASC');
$products = db_query_all('SELECT id, name, price, stock, category, image FROM products ORDER BY created_at DESC');

require __DIR__ . '/../partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <div class="grid">
      <div class="col-8">
        <h2>Manage products</h2>
        <div class="muted">Create, edit, and delete products.</div>
      </div>
      <div class="col-4 actions" style="justify-content:flex-end">
        <a class="btn" href="<?= e(base_url('admin/index.php')) ?>">Dashboard</a>
        <a class="btn" href="<?= e(base_url('admin/categories.php')) ?>">Categories</a>
      </div>
    </div>

    <div class="grid" style="margin-top:14px">
      <div class="col-12">
        <div class="card panel">
          <h3 style="margin-top:0"><?= $edit ? 'Edit product' : 'Add product' ?></h3>
          <form method="post" action="<?= e(base_url('admin/products.php')) ?>" data-validate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="<?= $edit ? 'update' : 'create' ?>">
            <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : 0 ?>">

            <div class="form-row">
              <label>
                Name
                <input type="text" name="name" value="<?= e($edit['name'] ?? '') ?>" data-required>
              </label>
              <label>
                Category
                <select name="category" data-required>
                  <option value="">Select…</option>
                  <?php foreach ($cats as $c): $n = (string)$c['name']; ?>
                    <option value="<?= e($n) ?>" <?= ($edit && (string)$edit['category'] === $n) ? 'selected' : '' ?>><?= e($n) ?></option>
                  <?php endforeach; ?>
                </select>
              </label>
            </div>

            <label>
              Description
              <textarea name="description"><?= e($edit['description'] ?? '') ?></textarea>
            </label>

            <div class="form-row">
              <label>
                Price
                <input type="text" name="price" value="<?= e($edit ? (string)$edit['price'] : '') ?>" placeholder="e.g. 49.90" data-required>
              </label>
              <label>
                Stock
                <input type="number" name="stock" min="0" value="<?= e($edit ? (string)$edit['stock'] : '0') ?>" data-required>
              </label>
            </div>

            <label>
              Image path (relative to public/)
              <input type="text" name="image" value="<?= e($edit['image'] ?? 'assets/images/products/photos/life-jacket.jpg') ?>">
              <div class="help">Example: <code>assets/images/products/photos/life-jacket.jpg</code></div>
            </label>

            <div class="actions">
              <button class="btn btn-primary" type="submit"><?= $edit ? 'Save changes' : 'Create product' ?></button>
              <?php if ($edit): ?>
                <a class="btn" href="<?= e(base_url('admin/products.php')) ?>">Cancel</a>
              <?php endif; ?>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div style="margin-top:14px">
      <table>
        <thead>
          <tr>
            <th>Product</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
            <tr>
              <td>
                <div style="display:flex; gap:10px; align-items:center">
                  <?php $img = product_image((string)($p['image'] ?? ''), (string)($p['category'] ?? ''), (int)($p['id'] ?? 0)); ?>
                  <img src="<?= e(base_url($img)) ?>" alt="" style="width:56px;height:42px;object-fit:cover;border-radius:10px;border:1px solid rgba(255,255,255,.12)">
                  <div>
                    <div><strong><?= e((string)$p['name']) ?></strong></div>
                    <div class="muted">#<?= (int)$p['id'] ?></div>
                  </div>
                </div>
              </td>
              <td><?= e((string)$p['category']) ?></td>
              <td>$<?= number_format((float)$p['price'], 2) ?></td>
              <td><?= (int)$p['stock'] ?></td>
              <td>
                <div class="actions">
                  <a class="btn btn-sm" href="<?= e(base_url('admin/products.php?edit=' . (int)$p['id'])) ?>">Edit</a>
                  <form method="post" action="<?= e(base_url('admin/products.php')) ?>" onsubmit="return confirm('Delete this product?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>

