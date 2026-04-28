<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/csrf.php';
require_once __DIR__ . '/../../src/db.php';

auth_require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit;
}

csrf_verify_or_abort();

$raw = $_POST['cart_json'] ?? '';
if (!is_string($raw) || $raw === '') {
  flash_set('error', 'Cart is empty.');
  redirect(base_url('cart.php'));
}

$cart = json_decode($raw, true);
if (!is_array($cart) || !isset($cart['items']) || !is_array($cart['items']) || count($cart['items']) === 0) {
  flash_set('error', 'Cart is empty.');
  redirect(base_url('cart.php'));
}

$user = auth_user();
$userId = (int)($user['id'] ?? 0);

$pdo = db();
$pdo->beginTransaction();

try {
  $total = 0.0;
  $itemsToInsert = [];

  $getProduct = $pdo->prepare('SELECT id, name, price, stock, image FROM products WHERE id = :id');
  $updateStock = $pdo->prepare('UPDATE products SET stock = stock - :qty, updated_at = NOW() WHERE id = :id AND stock >= :qty');

  foreach ($cart['items'] as $it) {
    $pid = (int)($it['product_id'] ?? 0);
    $qty = (int)($it['quantity'] ?? 0);
    if ($pid <= 0 || $qty <= 0) continue;

    $getProduct->execute([':id' => $pid]);
    $p = $getProduct->fetch();
    if (!$p) continue;

    // Decrement stock safely
    $updateStock->execute([':qty' => $qty, ':id' => $pid]);
    if ($updateStock->rowCount() !== 1) {
      throw new RuntimeException('Not enough stock for: ' . (string)$p['name']);
    }

    $priceEach = (float)$p['price'];
    $total += ($priceEach * $qty);
    $itemsToInsert[] = ['product_id' => $pid, 'quantity' => $qty, 'price_each' => $priceEach];
  }

  if (count($itemsToInsert) === 0) {
    throw new RuntimeException('Cart is empty.');
  }

  $createOrder = $pdo->prepare('INSERT INTO orders (user_id, total_price, status) VALUES (:uid, :total, :status) RETURNING id');
  $createOrder->execute([':uid' => $userId, ':total' => $total, ':status' => 'pending']);
  $orderId = (int)$createOrder->fetchColumn();

  $createItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, quantity, price_each) VALUES (:oid, :pid, :qty, :price)');
  foreach ($itemsToInsert as $x) {
    $createItem->execute([
      ':oid' => $orderId,
      ':pid' => $x['product_id'],
      ':qty' => $x['quantity'],
      ':price' => $x['price_each'],
    ]);
  }

  $pdo->commit();

  flash_set('success', 'Order created successfully!');
  redirect(base_url('cart.php?ordered=1'));
} catch (Throwable $e) {
  $pdo->rollBack();
  flash_set('error', 'Checkout failed: ' . $e->getMessage());
  redirect(base_url('cart.php'));
}

