<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/csrf.php';
require_once __DIR__ . '/../../src/validators.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit;
}

csrf_verify_or_abort();

$email = trim_str($_POST['email'] ?? '');
$password = (string)($_POST['password'] ?? '');

if (!is_valid_email($email) || $password === '') {
  flash_set('error', 'Email and password are required.');
  redirect(base_url('login.php'));
}

$res = auth_login_by_email_password($email, $password);
if (!$res['ok']) {
  flash_set('error', $res['error'] ?? 'Login failed.');
  redirect(base_url('login.php'));
}

flash_set('success', 'Welcome back!');
redirect(base_url(auth_is_admin() ? 'admin/index.php' : 'index.php'));

