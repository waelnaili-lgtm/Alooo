<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

function db_config(): array {
  static $config = null;
  if ($config === null) {
    $config = require __DIR__ . '/config.php';
  }
  return $config['db'];
}

function db_fail(PDOException $e, array $c): never {
  if (wants_json()) {
    json_response([
      'ok' => false,
      'error' => 'Database connection failed.',
      'hint' => 'Update database credentials (see src/config.php) and restart Apache / your PHP server.',
      'details' => $e->getMessage(),
    ], 500);
  }

  http_response_code(500);
  header('Content-Type: text/html; charset=utf-8');
  $msg = htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  $host = htmlspecialchars((string)($c['host'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  $port = (int)($c['port'] ?? 0);
  $name = htmlspecialchars((string)($c['name'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  $user = htmlspecialchars((string)($c['user'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

  echo <<<HTML
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Database connection failed</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#0b1220;color:#e5e7eb;margin:0;padding:24px}
    .card{max-width:920px;margin:0 auto;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:18px}
    code,pre{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}
    pre{white-space:pre-wrap;word-break:break-word;background:rgba(0,0,0,.25);padding:12px;border-radius:12px;border:1px solid rgba(255,255,255,.10)}
    .muted{opacity:.85}
  </style>
</head>
<body>
  <div class="card">
    <h2 style="margin:0 0 8px 0">Database connection failed</h2>
    <div class="muted">The store can’t reach the database. Most often this is a missing/incorrect password, wrong database name, or the database service isn’t running.</div>
    <h3 style="margin:16px 0 8px 0">Current config</h3>
    <pre>host={$host}
port={$port}
db={$name}
user={$user}</pre>
    <h3 style="margin:16px 0 8px 0">Fix</h3>
    <div class="muted">Update your credentials in <code>src/config.php</code> (or set <code>MM_DB_PASS</code> / <code>MM_DB_*</code> environment variables), then restart Apache.</div>
    <div class="muted" style="margin-top:10px">If you’re using the PHP built-in server for testing:</div>
    <pre>\$env:MM_DB_PASS="YOUR_DATABASE_PASSWORD"
cd C:\xampp\htdocs\wael\materiel-marine
C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public</pre>
    <h3 style="margin:16px 0 8px 0">Error details</h3>
    <pre>{$msg}</pre>
  </div>
</body>
</html>
HTML;
  exit;
}

function db_schema_fail(PDOException $e, array $c): never {
  if (wants_json()) {
    json_response([
      'ok' => false,
      'error' => 'Database schema not initialized.',
      'hint' => 'Import database/materiel_marine.sql into your materiel_marine database, then refresh the page.',
      'details' => $e->getMessage(),
    ], 500);
  }

  http_response_code(500);
  header('Content-Type: text/html; charset=utf-8');
  $msg = htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  $host = htmlspecialchars((string)($c['host'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  $port = (int)($c['port'] ?? 0);
  $name = htmlspecialchars((string)($c['name'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
  $user = htmlspecialchars((string)($c['user'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

  echo <<<HTML
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Database not initialized</title>
  <style>
    body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:#0b1220;color:#e5e7eb;margin:0;padding:24px}
    .card{max-width:980px;margin:0 auto;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:18px}
    code,pre{font-family:ui-monospace,SFMono-Regular,Menlo,Monaco,Consolas,monospace}
    pre{white-space:pre-wrap;word-break:break-word;background:rgba(0,0,0,.25);padding:12px;border-radius:12px;border:1px solid rgba(255,255,255,.10)}
    .muted{opacity:.85}
    .steps li{margin:6px 0}
  </style>
</head>
<body>
  <div class="card">
    <h2 style="margin:0 0 8px 0">Store database isn’t set up yet</h2>
    <div class="muted">The website can reach your database server, but the product tables haven’t been created yet.</div>

    <h3 style="margin:16px 0 8px 0">Connected to</h3>
    <pre>host={$host}
port={$port}
db={$name}
user={$user}</pre>

    <h3 style="margin:16px 0 8px 0">Fix (one-time setup)</h3>
    <ol class="steps">
      <li>Open your database tool and select the <code>materiel_marine</code> database</li>
      <li>Open a SQL window / query tool</li>
      <li>Run the file: <code>database/materiel_marine.sql</code></li>
    </ol>

    <h3 style="margin:16px 0 8px 0">Error details</h3>
    <pre>{$msg}</pre>
  </div>
</body>
</html>
HTML;
  exit;
}

function db_handle_pdo_exception(PDOException $e): never {
  $sqlState = (string)$e->getCode();
  $c = db_config();

  // 42P01 = undefined_table (e.g., "relation products does not exist")
  if ($sqlState === '42P01') {
    db_schema_fail($e, $c);
  }

  // Otherwise bubble up with the original message.
  throw $e;
}

function db(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;

  $c = db_config();
  $dsn = sprintf('pgsql:host=%s;port=%d;dbname=%s', $c['host'], (int)$c['port'], $c['name']);

  try {
    $pdo = new PDO($dsn, $c['user'], $c['pass'], [
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      PDO::ATTR_EMULATE_PREPARES => false,
    ]);
  } catch (PDOException $e) {
    db_fail($e, $c);
  }

  return $pdo;
}

function db_query_all(string $sql, array $params = []): array {
  try {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
  } catch (PDOException $e) {
    db_handle_pdo_exception($e);
  }
}

function db_query_one(string $sql, array $params = []): ?array {
  try {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $row = $stmt->fetch();
    return $row ? $row : null;
  } catch (PDOException $e) {
    db_handle_pdo_exception($e);
  }
}

function db_query_value(string $sql, array $params = []) {
  try {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
  } catch (PDOException $e) {
    db_handle_pdo_exception($e);
  }
}

