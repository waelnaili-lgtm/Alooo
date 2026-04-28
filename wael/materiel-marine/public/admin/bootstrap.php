<?php
declare(strict_types=1);

require_once __DIR__ . '/../../src/helpers.php';
require_once __DIR__ . '/../../src/db.php';
require_once __DIR__ . '/../../src/csrf.php';
require_once __DIR__ . '/../../src/validators.php';

$cfgToken = trim((string)(app_config()['admin_bootstrap_token'] ?? ''));

function h(string $s): string {
  return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function bootstrap_token_file(): string {
  return __DIR__ . '/../../src/.mm_admin_bootstrap_token';
}

function bootstrap_expected_token(string $cfgToken): string {
  $cfgToken = trim($cfgToken);
  if ($cfgToken !== '') return $cfgToken;

  start_session();
  $sess = $_SESSION['mm_bootstrap_token'] ?? null;
  if (is_string($sess)) {
    $sess = trim($sess);
    if ($sess !== '') return $sess;
  }

  $path = bootstrap_token_file();
  $existing = @file_get_contents($path);
  if (is_string($existing)) {
    $existing = trim($existing);
    if ($existing !== '') return $existing;
  }

  $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
  $written = @file_put_contents($path, $token . PHP_EOL, LOCK_EX);
  if ($written === false) {
    $_SESSION['mm_bootstrap_token'] = $token;
    return $token;
  }

  return $token;
}

$adminCount = (int)db_query_value("SELECT COUNT(*) FROM users WHERE role = 'admin'");

if ($adminCount > 0) {
  @unlink(bootstrap_token_file());
  start_session();
  unset($_SESSION['mm_bootstrap_token']);
  http_response_code(200);
  header('Content-Type: text/html; charset=utf-8');
  echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><title>Admin already configured</title></head><body style="font-family:system-ui;padding:24px">';
  echo '<h2>Admin is already configured</h2>';
  echo '<p>An admin user already exists. You can delete <code>public/admin/bootstrap.php</code> for safety.</p>';
  echo '<p><a href="' . h(base_url('admin/index.php')) . '">Open admin dashboard</a></p>';
  echo '</body></html>';
  exit;
}

$expectedToken = bootstrap_expected_token($cfgToken);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_verify_or_abort();

  $postedToken = trim((string)($_POST['setup_token'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));

  if ($expectedToken === '') {
    flash_set('error', 'Could not generate a setup token. Set MM_ADMIN_BOOTSTRAP_TOKEN / app admin_bootstrap_token in src/config.php.');
    redirect(base_url('admin/bootstrap.php'));
  }

  if ($postedToken === '' || !hash_equals($expectedToken, $postedToken)) {
    flash_set('error', 'Invalid setup token.');
    redirect(base_url('admin/bootstrap.php'));
  }
  if ($email === '' || !is_valid_email($email)) {
    flash_set('error', 'Please enter a valid email for an existing account.');
    redirect(base_url('admin/bootstrap.php'));
  }

  $u = db_query_one('SELECT id, role FROM users WHERE email = :e LIMIT 1', [':e' => $email]);
  if (!$u) {
    flash_set('error', 'No user exists with that email. Register first, then run bootstrap again.');
    redirect(base_url('admin/bootstrap.php'));
  }

  $stmt = db()->prepare("UPDATE users SET role = 'admin' WHERE id = :id");
  $stmt->execute([':id' => (int)$u['id']]);

  @unlink(bootstrap_token_file());
  start_session();
  unset($_SESSION['mm_bootstrap_token']);

  flash_set('success', 'Admin access granted. Please log in again if you are already signed in.');
  redirect(base_url('login.php'));
}

http_response_code(200);
header('Content-Type: text/html; charset=utf-8');

$flashError = flash_get('error');
$flashSuccess = flash_get('success');

echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin bootstrap</title></head>';
echo '<body style="font-family:system-ui;padding:24px;background:#0b1220;color:#e9f2ff">';
echo '<div style="max-width:720px;margin:0 auto;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:18px">';
echo '<h2 style="margin:0 0 8px 0">One-time admin access</h2>';
echo '<p style="opacity:.85;margin:0 0 14px 0">Use this only on your local machine. After you can open the admin dashboard, delete <code>public/admin/bootstrap.php</code>.</p>';

if ($flashError) echo '<div style="margin:12px 0;padding:12px;border-radius:14px;border:1px solid rgba(255,77,109,.25);background:rgba(255,77,109,.12)">' . h($flashError) . '</div>';
if ($flashSuccess) echo '<div style="margin:12px 0;padding:12px;border-radius:14px;border:1px solid rgba(45,224,194,.25);background:rgba(45,224,194,.12)">' . h($flashSuccess) . '</div>';

if ($expectedToken === '') {
  echo '<div style="margin:12px 0;padding:12px;border-radius:14px;border:1px solid rgba(255,77,109,.25);background:rgba(255,77,109,.12)">';
  echo 'Could not generate a setup token automatically. Fix folder permissions so PHP can write <code>' . h(bootstrap_token_file()) . '</code>, ';
  echo 'or set <code>MM_ADMIN_BOOTSTRAP_TOKEN</code> / <code>admin_bootstrap_token</code> in <code>src/config.php</code>.';
  echo '</div>';
  echo '</div></body></html>';
  exit;
}

echo '<div style="margin:12px 0;padding:12px;border-radius:14px;border:1px solid rgba(52,183,255,.22);background:rgba(52,183,255,.10)">';
echo '<div style="opacity:.85;font-size:13px;margin-bottom:6px">Your one-time setup token</div>';
echo '<div style="font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; font-size:13px; word-break:break-all; user-select:all">' . h($expectedToken) . '</div>';
echo '<div style="opacity:.75;font-size:13px;margin-top:8px">This token is saved locally as <code>' . h(bootstrap_token_file()) . '</code> (delete it after setup).</div>';
echo '</div>';

echo '<form method="post" action="' . h(base_url('admin/bootstrap.php')) . '" style="display:grid;gap:12px;margin-top:12px">';
echo csrf_field();
echo '<label style="display:grid;gap:6px;opacity:.9">Setup token<input name="setup_token" value="' . h($expectedToken) . '" autocomplete="off" required></label>';
echo '<label style="display:grid;gap:6px;opacity:.9">User email to promote<input type="email" name="email" required></label>';
echo '<button type="submit" style="padding:12px 14px;border-radius:14px;border:1px solid rgba(52,183,255,.35);background:linear-gradient(135deg, rgba(52,183,255,.35), rgba(45,224,194,.22));color:#e9f2ff;font-weight:800;cursor:pointer">Grant admin</button>';
echo '</form>';

echo '<p style="opacity:.75;margin:14px 0 0 0;font-size:14px;line-height:1.55">This promotes an <strong>existing</strong> registered user to admin. If you have no users yet, register on the storefront first.</p>';
echo '</div></body></html>';
