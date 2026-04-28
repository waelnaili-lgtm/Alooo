<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/csrf.php';

auth_require_admin();
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify_or_abort();
  $orderId = (int)($_POST['order_id'] ?? 0);
  $status = (string)($_POST['status'] ?? 'pending');
  if (!in_array($status, ['pending','shipped','delivered'], true)) $status = 'pending';

  $stmt = $pdo->prepare('UPDATE orders SET status = :s, updated_at = NOW() WHERE id = :id');
  $stmt->execute([':s' => $status, ':id' => $orderId]);
  flash_set('success', 'Order updated.');
  redirect(base_url('admin/orders.php'));
}

$orders = db_query_all("
  SELECT o.id, o.total_price, o.status, o.created_at, u.name AS user_name, u.email AS user_email
  FROM orders o
  JOIN users u ON u.id = o.user_id
  ORDER BY o.created_at DESC
");

$itemsStmt = $pdo->prepare("
  SELECT oi.order_id, oi.quantity, oi.price_each, p.name
  FROM order_items oi
  JOIN products p ON p.id = oi.product_id
  WHERE oi.order_id = :oid
  ORDER BY oi.id ASC
");

require __DIR__ . '/../partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <div class="grid">
      <div class="col-8">
        <h2>Manage orders</h2>
        <div class="muted">Update status: pending → shipped → delivered.</div>
      </div>
      <div class="col-4 actions" style="justify-content:flex-end">
        <a class="btn" href="<?= e(base_url('admin/index.php')) ?>">Dashboard</a>
      </div>
    </div>

    <div style="margin-top:14px">
      <?php if (!$orders): ?>
        <div class="muted">No orders yet.</div>
      <?php endif; ?>

      <?php foreach ($orders as $o): ?>
        <?php
          $itemsStmt->execute([':oid' => (int)$o['id']]);
          $items = $itemsStmt->fetchAll();
        ?>
        <div class="card panel" style="margin-bottom:12px">
          <div class="actions" style="align-items:center">
            <div>
              <div><strong>Order #<?= (int)$o['id'] ?></strong> <span class="badge"><?= e((string)$o['status']) ?></span></div>
              <div class="muted"><?= e((string)$o['created_at']) ?> • <?= e((string)$o['user_name']) ?> (<?= e((string)$o['user_email']) ?>)</div>
            </div>
            <div class="right"><strong>$<?= number_format((float)$o['total_price'], 2) ?></strong></div>
          </div>

          <div style="margin-top:10px">
            <table>
              <thead>
                <tr>
                  <th>Item</th>
                  <th>Qty</th>
                  <th>Price each</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($items as $it): ?>
                  <tr>
                    <td><?= e((string)$it['name']) ?></td>
                    <td><?= (int)$it['quantity'] ?></td>
                    <td>$<?= number_format((float)$it['price_each'], 2) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <form method="post" action="<?= e(base_url('admin/orders.php')) ?>" style="margin-top:10px">
            <?= csrf_field() ?>
            <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
            <div class="actions">
              <label style="min-width:220px">
                Status
                <select name="status">
                  <option value="pending" <?= ((string)$o['status'] === 'pending') ? 'selected' : '' ?>>pending</option>
                  <option value="shipped" <?= ((string)$o['status'] === 'shipped') ? 'selected' : '' ?>>shipped</option>
                  <option value="delivered" <?= ((string)$o['status'] === 'delivered') ? 'selected' : '' ?>>delivered</option>
                </select>
              </label>
              <button class="btn btn-primary" type="submit">Update</button>
            </div>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>

