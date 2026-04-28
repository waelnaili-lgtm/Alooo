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

  if ($action === 'create') {
    $name = trim_str($_POST['name'] ?? '');
    if ($name === '') {
      flash_set('error', 'Category name is required.');
      redirect(base_url('admin/categories.php'));
    }
    try {
      $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (:n)');
      $stmt->execute([':n' => $name]);
      flash_set('success', 'Category created.');
      redirect(base_url('admin/categories.php'));
    } catch (PDOException $e) {
      flash_set('error', 'Category already exists.');
      redirect(base_url('admin/categories.php'));
    }
  }

  if ($action === 'delete') {
    $id = to_int($_POST['id'] ?? 0, 0);
    $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id');
    $stmt->execute([':id' => $id]);
    flash_set('success', 'Category deleted.');
    redirect(base_url('admin/categories.php'));
  }
}

$cats = db_query_all('SELECT id, name, created_at FROM categories ORDER BY name ASC');

require __DIR__ . '/../partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <div class="grid">
      <div class="col-8">
        <h2>Manage categories</h2>
        <div class="muted">Used to filter products. Products store the category name.</div>
      </div>
      <div class="col-4 actions" style="justify-content:flex-end">
        <a class="btn" href="<?= e(base_url('admin/index.php')) ?>">Dashboard</a>
        <a class="btn" href="<?= e(base_url('admin/products.php')) ?>">Products</a>
      </div>
    </div>

    <div class="grid" style="margin-top:14px">
      <div class="col-6">
        <div class="card panel">
          <h3 style="margin-top:0">Add category</h3>
          <form method="post" action="<?= e(base_url('admin/categories.php')) ?>" data-validate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="create">
            <label>
              Name
              <input type="text" name="name" placeholder="e.g. Safety" data-required>
            </label>
            <button class="btn btn-primary" type="submit">Create</button>
          </form>
        </div>
      </div>
      <div class="col-6">
        <div class="card panel">
          <h3 style="margin-top:0">Notes</h3>
          <div class="muted">
            If you rename a category, update product rows that use it.
            Product categories are stored as text for fast storefront filtering.
          </div>
        </div>
      </div>
    </div>

    <div style="margin-top:14px">
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Created</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cats as $c): ?>
            <tr>
              <td><strong><?= e((string)$c['name']) ?></strong></td>
              <td class="muted"><?= e((string)$c['created_at']) ?></td>
              <td>
                <form method="post" action="<?= e(base_url('admin/categories.php')) ?>" onsubmit="return confirm('Delete this category?')">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                  <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>

