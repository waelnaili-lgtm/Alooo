<?php
declare(strict_types=1);

// Local database configuration.
// You can either edit this file OR set environment variables:
// MM_DB_HOST, MM_DB_PORT, MM_DB_NAME, MM_DB_USER, MM_DB_PASS

if (!function_exists('env_str')) {
  function env_str(string $key, string $default): string {
    $v = getenv($key);
    if ($v === false) return $default;
    $v = trim((string)$v);
    return $v === '' ? $default : $v;
  }
}

if (!function_exists('env_int')) {
  function env_int(string $key, int $default): int {
    $v = getenv($key);
    if ($v === false) return $default;
    $v = trim((string)$v);
    if ($v === '') return $default;
    return (int)$v;
  }
}

return [
  'db' => [
    'host' => env_str('MM_DB_HOST', '127.0.0.1'),
    'port' => env_int('MM_DB_PORT', 5432),
    'name' => env_str('MM_DB_NAME', 'materiel_marine'),
    'user' => env_str('MM_DB_USER', 'postgres'),
    // Most Postgres installs require a password; set MM_DB_PASS or edit here.
    'pass' => env_str('MM_DB_PASS', 'postgres'),
  ],
  'app' => [
    'name' => 'Matériel Marine',
    'base_url' => '', // e.g. '/materiel-marine/public' if not using a vhost
    // Optional override for /public/admin/bootstrap.php (otherwise a token is generated automatically).
    'admin_bootstrap_token' => env_str('MM_ADMIN_BOOTSTRAP_TOKEN', ''),
  ],
];

