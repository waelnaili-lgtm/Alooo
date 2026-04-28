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
  $id = (int)($_POST['id'] ?? 0);
  $role = (string)($_POST['role'] ?? 'customer');
  if (!in_array($role, ['admin','customer'], true)) $role = 'customer';

  $stmt = $pdo->prepare('UPDATE users SET role = :r WHERE id = :id');
  $stmt->execute([':r' => $role, ':id' => $id]);
  flash_set('success', 'User updated.');
  redirect(base_url('admin/users.php'));
}

$users = db_query_all('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC');

require __DIR__ . '/../partials/header.php';
?>

<div class="container">
  <section class="card panel">
    <div class="grid">
      <div class="col-8">
        <h2>Manage users</h2>
        <div class="muted">Change user roles (admin/customer).</div>
      </div>
      <div class="col-4 actions" style="justify-content:flex-end">
        <a class="btn" href="<?= e(base_url('admin/index.php')) ?>">Dashboard</a>
      </div>
    </div>

    <div style="margin-top:14px">
      <table>
        <thead>
          <tr>
            <th>User</th>
            <th>Role</th>
            <th>Created</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td>
                <div><strong><?= e((string)$u['name']) ?></strong></div>
                <div class="muted"><?= e((string)$u['email']) ?> • #<?= (int)$u['id'] ?></div>
              </td>
              <td><span class="badge"><?= e((string)$u['role']) ?></span></td>
              <td class="muted"><?= e((string)$u['created_at']) ?></td>
              <td style="width:280px">
                <form method="post" action="<?= e(base_url('admin/users.php')) ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                  <div class="actions">
                    <select name="role">
                      <option value="customer" <?= ((string)$u['role'] === 'customer') ? 'selected' : '' ?>>customer</option>
                      <option value="admin" <?= ((string)$u['role'] === 'admin') ? 'selected' : '' ?>>admin</option>
                    </select>
                    <button class="btn btn-sm btn-primary" type="submit">Save</button>
                  </div>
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

