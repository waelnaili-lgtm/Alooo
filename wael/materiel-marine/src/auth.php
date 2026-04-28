<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/db.php';

function auth_user(): ?array {
  start_session();
  $u = $_SESSION['user'] ?? null;
  return is_array($u) ? $u : null;
}

function auth_is_logged_in(): bool {
  return auth_user() !== null;
}

function auth_is_admin(): bool {
  $u = auth_user();
  return $u && ($u['role'] ?? '') === 'admin';
}

function auth_require_login(): void {
  if (!auth_is_logged_in()) {
    flash_set('error', 'Please log in first.');
    redirect(base_url('login.php'));
  }
}

function auth_require_admin(): void {
  auth_require_login();
  if (!auth_is_admin()) {
    flash_set('error', 'Admin access required. If you just created the database, finish the one-time admin setup first.');
    redirect(base_url('index.php'));
  }
}

function auth_login_by_email_password(string $email, string $password): array {
  $row = db_query_one('SELECT id, name, email, password_hash, role FROM users WHERE email = :email LIMIT 1', [':email' => $email]);

  if (!$row || !password_verify($password, $row['password_hash'])) {
    return ['ok' => false, 'error' => 'Invalid email or password'];
  }

  start_session();
  $_SESSION['user'] = [
    'id' => (int)$row['id'],
    'name' => (string)$row['name'],
    'email' => (string)$row['email'],
    'role' => (string)$row['role'],
  ];

  session_regenerate_id(true);
  return ['ok' => true];
}

function auth_logout(): void {
  start_session();
  unset($_SESSION['user']);
  session_regenerate_id(true);
}

