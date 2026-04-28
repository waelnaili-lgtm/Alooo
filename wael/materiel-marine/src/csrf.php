<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function csrf_token(): string {
  start_session();
  if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }
  return $_SESSION['csrf_token'];
}

function csrf_field(): string {
  $t = csrf_token();
  return '<input type="hidden" name="csrf_token" value="' . e($t) . '">';
}

function csrf_verify_or_abort(): void {
  start_session();
  $sessionToken = $_SESSION['csrf_token'] ?? null;
  $posted = $_POST['csrf_token'] ?? null;

  if (!is_string($sessionToken) || !is_string($posted) || !hash_equals($sessionToken, $posted)) {
    if (wants_json()) {
      json_response(['ok' => false, 'error' => 'Invalid CSRF token'], 400);
    }
    http_response_code(400);
    echo 'Bad Request (CSRF)';
    exit;
  }
}

