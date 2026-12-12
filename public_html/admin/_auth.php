<?php
/** Admin login, session and CSRF protection. Included at the top of every admin page. */
require_once dirname(__DIR__) . '/includes/config.php';

header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

session_name('srv_admin');
session_set_cookie_params(['lifetime' => 0, 'path' => '/admin', 'httponly' => true, 'samesite' => 'Strict',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_start();

if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

function csrf_field() { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function check_csrf()
{
    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) { http_response_code(400); exit('Session expired. Go back and try again.'); }
}
function admin_password_ok() { return ADMIN_PASSWORD !== 'CHANGE-ME' && strlen(ADMIN_PASSWORD) >= 10; }
function is_admin() { return !empty($_SESSION['admin']) && ($_SESSION['last'] ?? 0) > time() - 4 * 3600; }
function flash($msg = null)
{
    if ($msg !== null) { $_SESSION['flash'] = $msg; return ''; }
    $m = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $m;
}

// Login form submitted
$loginError = '';
if (isset($_POST['login_password'])) {
    check_csrf();
    sleep(1); // slows down password guessing
    if (admin_password_ok() && hash_equals(ADMIN_PASSWORD, (string) $_POST['login_password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true; $_SESSION['last'] = time();
        header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?')); exit;
    }
    $loginError = 'Wrong password.';
}

if (!is_admin()) {
    admin_head('Admin login', false); ?>
    <div class="login">
      <h1>Sundarban<span>.</span> Admin</h1>
      <?php if (!admin_password_ok()): ?>
        <p class="alert">The admin panel is locked. Open <b>includes/config.php</b> on your hosting and set <b>ADMIN_PASSWORD</b> to your own password (at least 10 characters), then reload this page.</p>
      <?php else: ?>
        <form method="post">
          <?= csrf_field() ?>
          <label>Password<input type="password" name="login_password" autofocus required autocomplete="current-password"></label>
          <?php if ($loginError): ?><p class="alert"><?= e($loginError) ?></p><?php endif; ?>
          <button class="b gold">Log in</button>
        </form>
      <?php endif; ?>
    </div>
    <?php admin_foot(); exit;
}
$_SESSION['last'] = time();

function admin_head($title, $nav = true)
{ ?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · <?= e(SITE_NAME) ?></title>
<link rel="icon" type="image/png" href="/images/tiger-cursor.png">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/admin/admin.css">
</head><body>
<?php if ($nav): ?>
<header class="top">
  <a href="/admin/" class="brand">Sundarban<span>.</span> <small>Admin</small></a>
  <nav>
    <a href="/admin/"<?= basename($_SERVER['SCRIPT_NAME']) === 'index.php' ? ' class="on"' : '' ?>>Bookings</a>
    <a href="/admin/packages.php"<?= basename($_SERVER['SCRIPT_NAME']) === 'packages.php' ? ' class="on"' : '' ?>>Packages</a>
    <a href="/" target="_blank">View site ↗</a>
    <a href="/admin/logout.php">Log out</a>
  </nav>
</header>
<?php if ($m = flash()): ?><div class="flash"><?= e($m) ?></div><?php endif; ?>
<?php endif; ?>
<main class="wrap">
<?php }

function admin_foot() { echo "</main></body></html>"; }