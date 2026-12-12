<?php
/*
 * Safety net: if the server did not apply the /packages/ rules in .htaccess,
 * Apache sends those visitors here. Serve the right package page instead of a 404.
 */
if (!defined('IN_404_FALLBACK')) {
    define('IN_404_FALLBACK', true);
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    if (preg_match('#^/packages/?$#', $path) && is_file(__DIR__ . '/packages.php')) {
        http_response_code(200); require __DIR__ . '/packages.php'; exit;
    }
    if (preg_match('#^/packages/([a-z0-9-]+)/?$#i', $path, $m) && is_file(__DIR__ . '/package.php')) {
        $_GET['slug'] = strtolower($m[1]);
        http_response_code(200); require __DIR__ . '/package.php'; exit;
    }
}
require_once __DIR__ . '/includes/config.php';
http_response_code(404);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Page not found | <?= e(SITE_NAME) ?></title>
  <meta name="robots" content="noindex" />
  <link rel="icon" type="image/png" href="/images/tiger-cursor.png" />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@700&family=Inter:wght@400;500&display=swap" rel="stylesheet" />
  <style>
    *{margin:0;padding:0;box-sizing:border-box}
    body{min-height:100vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:24px;
      font-family:'Inter',sans-serif;color:#f7f2e9;
      background:linear-gradient(rgba(6,20,15,.78),rgba(6,20,15,.9)),url('/images/hero-tiger.jpg') center/cover no-repeat}
    h1{font-family:'Cormorant Garamond',serif;font-size:clamp(3.5rem,12vw,7rem);color:#d9a441;line-height:1}
    h2{font-family:'Cormorant Garamond',serif;font-size:clamp(1.4rem,4vw,2rem);margin:12px 0}
    p{opacity:.85;max-width:460px;margin:0 auto 28px}
    a{display:inline-block;margin:6px;padding:13px 28px;border-radius:40px;text-decoration:none;font-weight:500}
    .a1{background:#d9a441;color:#0e2a20}.a2{border:1px solid #d9a441;color:#d9a441}
  </style>
</head>
<body>
  <main>
    <h1>404</h1>
    <h2>Lost in the mangroves?</h2>
    <p>This trail doesn't exist. Head back to the jetty and pick a new adventure.</p>
    <a class="a1" href="/">Back to Home</a>
    <a class="a2" href="/booking.html">Plan My Trip</a>
  </main>
</body>
</html>
