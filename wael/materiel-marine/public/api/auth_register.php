<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/csrf.php';
require_once __DIR__ . '/../../src/validators.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit;
}

csrf_verify_or_abort();

$name = trim_str($_POST['name'] ?? '');
$email = trim_str($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');

if ($name === '' || !require_min_len($name, 2)) {
  flash_set('error', 'Name is required (min 2 characters).');
  redirect(base_url('register.php'));
}
if (!is_valid_email($email)) {
  flash_set('error', 'Please enter a valid email.');
  redirect(base_url('register.php'));
}
if (!require_min_len($password, 6)) {
  flash_set('error', 'Password must be at least 6 characters.');
  redirect(base_url('register.php'));
}

try {
  $hash = password_hash($password, PASSWORD_DEFAULT);
  $adminCount = (int)db_query_value("SELECT COUNT(*) FROM users WHERE role = 'admin'");
  $role = $adminCount === 0 ? 'admin' : 'customer';

  $stmt = db()->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (:name, :email, :hash, :role)');
  $stmt->execute([
    ':name' => $name,
    ':email' => $email,
    ':hash' => $hash,
    ':role' => $role,
  ]);

  if ($role === 'admin') {
    flash_set('success', 'Account created. You are the first user, so you were granted admin access. Please log in.');
  } else {
    flash_set('success', 'Account created. Please log in.');
  }
  redirect(base_url('login.php'));
} catch (PDOException $e) {
  // Likely duplicate email
  flash_set('error', 'This email is already registered.');
  redirect(base_url('register.php'));
}

