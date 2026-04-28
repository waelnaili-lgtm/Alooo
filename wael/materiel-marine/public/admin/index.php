<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/db.php';

auth_require_admin();

$counts = [
  'products' => (int)db_query_value('SELECT COUNT(*) FROM products'),
  'orders_pending' => (int)db_query_value("SELECT COUNT(*) FROM orders WHERE status = 'pending'"),
  'users' => (int)db_query_value('SELECT COUNT(*) FROM users'),
  'categories' => (int)db_query_value('SELECT COUNT(*) FROM categories'),
];

require __DIR__ . '/../partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <div class="grid">
      <div class="col-8">
        <h2>Admin dashboard</h2>
        <div class="muted">Manage products, categories, users, and orders.</div>
      </div>
      <div class="col-4 actions" style="justify-content:flex-end">
        <a class="btn" href="<?= e(base_url('admin/products.php')) ?>">Products</a>
        <a class="btn" href="<?= e(base_url('admin/orders.php')) ?>">Orders</a>
      </div>
    </div>

    <div class="grid" style="margin-top:12px">
      <div class="col-3"><div class="card panel"><div class="muted">Products</div><div style="font-size:26px;font-weight:800"><?= $counts['products'] ?></div></div></div>
      <div class="col-3"><div class="card panel"><div class="muted">Pending orders</div><div style="font-size:26px;font-weight:800"><?= $counts['orders_pending'] ?></div></div></div>
      <div class="col-3"><div class="card panel"><div class="muted">Users</div><div style="font-size:26px;font-weight:800"><?= $counts['users'] ?></div></div></div>
      <div class="col-3"><div class="card panel"><div class="muted">Categories</div><div style="font-size:26px;font-weight:800"><?= $counts['categories'] ?></div></div></div>
    </div>

    <div class="grid" style="margin-top:12px">
      <div class="col-4"><a class="btn btn-primary" href="<?= e(base_url('admin/products.php')) ?>">Manage products</a></div>
      <div class="col-4"><a class="btn" href="<?= e(base_url('admin/categories.php')) ?>">Manage categories</a></div>
      <div class="col-4"><a class="btn" href="<?= e(base_url('admin/users.php')) ?>">Manage users</a></div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>

