<?php
/** Shared header and footer for the package pages. */

function page_head(array $o)
{
    $title = $o['title']; $desc = $o['description']; $canonical = $o['canonical'];
    $image = $o['image'] ?? SITE_URL . '/images/hero-tiger.jpg';
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($desc) ?>" />
  <meta name="robots" content="index, follow, max-image-preview:large" />
  <meta name="theme-color" content="#0e2a20" />
  <link rel="canonical" href="<?= e($canonical) ?>" />
  <link rel="icon" type="image/png" href="/images/tiger-cursor.png" />
  <link rel="apple-touch-icon" href="/images/tiger-cursor.png" />
  <link rel="manifest" href="/site.webmanifest" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="<?= e(SITE_NAME) ?>" />
  <meta property="og:locale" content="en_IN" />
  <meta property="og:url" content="<?= e($canonical) ?>" />
  <meta property="og:title" content="<?= e($title) ?>" />
  <meta property="og:description" content="<?= e($desc) ?>" />
  <meta property="og:image" content="<?= e($image) ?>" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="<?= e($title) ?>" />
  <meta name="twitter:description" content="<?= e($desc) ?>" />
  <meta name="twitter:image" content="<?= e($image) ?>" />
  <?php foreach (($o['jsonld'] ?? []) as $ld): ?>
  <script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
  <?php endforeach; ?>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="/style.css">
  <link rel="stylesheet" href="/package.css">
</head>
<body class="pk-page">
  <div id="progress"></div>
  <div id="loader"><div class="ring"></div><p>SUNDARBAN EXPLORER</p></div>
  <a href="#main" class="skip-link">Skip to content</a>
  <header id="navbar">
    <a href="/" class="logo" aria-label="<?= e(SITE_NAME) ?> home">Sundarban<span>.</span></a>
    <nav id="navLinks" aria-label="Main menu">
      <a href="/#tiger">The Tiger</a>
      <a href="/#village">Village Life</a>
      <a href="/packages/"<?= ($o['nav'] ?? '') === 'packages' ? ' aria-current="page"' : '' ?>>Packages</a>
      <a href="/#wildlife">Wildlife</a>
      <a href="/#faq">FAQ</a>
      <a href="/booking.html" class="btn-nav">Plan My Trip</a>
    </nav>
    <div id="menuBtn" role="button" tabindex="0" aria-label="Open menu" aria-controls="navLinks"><span></span><span></span><span></span></div>
  </header>
  <main id="main">
<?php
}

function page_foot()
{
    ?>
  </main>
  <footer>
    <div class="f-grid">
      <div><a href="/" class="logo">Sundarban<span>.</span></a>
        <p>Authentic, responsible journeys into the world's largest mangrove forest.</p>
      </div>
      <div>
        <h4>Packages</h4>
        <?php foreach (array_slice(all_packages(true), 0, 6) as $p): ?><a href="<?= e(package_url($p)) ?>"><?= e($p['name']) ?></a><?php endforeach; ?>
        <a href="/packages/">All packages →</a>
      </div>
      <div>
        <h4>Contact</h4>
        <address>
          <p>📍 <?= e(ADDRESS_TEXT) ?></p>
          <p>📞 <a href="tel:<?= e(PHONE_TEL) ?>"><?= e(PHONE_DISPLAY) ?></a></p>
          <p>✉️ <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></p>
        </address>
      </div>
    </div>
    <p class="copy">© <?= date('Y') ?> <?= e(SITE_NAME) ?> · Travel responsibly, protect the tiger 🌿</p>
  </footer>
  <a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>" class="whatsapp" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">💬</a>
  <button id="toTop" aria-label="Back to top">↑</button>
  <div id="lightbox"><span id="closeLb" role="button" aria-label="Close photo">✕</span><img id="lbImg" alt="" /></div>
  <script src="/script.js" defer></script>
  <script src="/package.js" defer></script>
</body>
</html>
<?php
}