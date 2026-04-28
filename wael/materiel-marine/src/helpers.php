<?php
declare(strict_types=1);

function app_config(): array {
  static $config = null;
  if ($config === null) {
    $config = require __DIR__ . '/config.php';
  }
  return $config['app'];
}

function detect_public_base_url(): string {
  $sapi = PHP_SAPI;
  if ($sapi === 'cli' || $sapi === 'phpdbg') return '';

  $script = (string)($_SERVER['SCRIPT_NAME'] ?? '');
  if ($script === '') return '';

  $script = str_replace('\\', '/', $script);
  $parts = array_values(array_filter(explode('/', $script), static fn($p) => $p !== ''));
  $idx = array_search('public', $parts, true);
  if ($idx === false) {
    // Fallback: assume the script lives directly under `public/`
    $dir = rtrim(str_replace('\\', '/', dirname($script)), '/');
    return $dir === '' ? '' : $dir;
  }

  $baseParts = array_slice($parts, 0, $idx + 1);
  return '/' . implode('/', $baseParts);
}

function base_url(string $path = ''): string {
  $configured = rtrim((string)(app_config()['base_url'] ?? ''), '/');
  $base = $configured !== '' ? $configured : detect_public_base_url();
  $path = '/' . ltrim($path, '/');
  return $base . ($path === '/' ? '/' : $path);
}

function e(?string $value): string {
  return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $to): never {
  header('Location: ' . $to);
  exit;
}

function start_session(): void {
  if (session_status() === PHP_SESSION_ACTIVE) return;
  session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => false, // local http on XAMPP
  ]);
  session_start();
}

function flash_set(string $key, string $message): void {
  start_session();
  $_SESSION['flash'][$key] = $message;
}

function flash_get(string $key): ?string {
  start_session();
  if (!isset($_SESSION['flash'][$key])) return null;
  $msg = (string)$_SESSION['flash'][$key];
  unset($_SESSION['flash'][$key]);
  return $msg;
}

function wants_json(): bool {
  $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
  return str_contains($accept, 'application/json');
}

function json_response(array $data, int $status = 200): never {
  http_response_code($status);
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}

function product_image(?string $image, ?string $category, int $id = 0): string {
  $image = trim((string)($image ?? ''));
  $category = trim((string)($category ?? ''));

  if ($image !== '' && $image !== 'assets/images/placeholder.svg') {
    return $image;
  }

  $c = strtolower($category);
  if (str_contains($c, 'safety')) return 'assets/images/products/photos/life-jacket.jpg';
  if (str_contains($c, 'navigation')) return 'assets/images/products/photos/nav-lights.jpg';
  if (str_contains($c, 'fishing')) return 'assets/images/products/photos/fishing-kit.jpg';
  if (str_contains($c, 'maintenance')) return 'assets/images/products/photos/engine-oil.jpg';

  // Spread defaults a bit if category is unknown.
  $pool = [
    'assets/images/products/photos/gps-mount.jpg',
    'assets/images/products/photos/nav-lights.jpg',
    'assets/images/products/photos/life-jacket.jpg',
    'assets/images/products/photos/fishing-kit.jpg',
  ];
  $idx = $id > 0 ? ($id % count($pool)) : 0;
  return $pool[$idx] ?? 'assets/images/placeholder.svg';
}

