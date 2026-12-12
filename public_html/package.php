<?php
require_once __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/layout.php';

$slug = isset($_GET['slug']) ? preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['slug'])) : '';
$p = $slug ? find_package($slug) : null;
if (!$p) { http_response_code(404); require __DIR__ . '/404.php'; exit; }

$url = package_url($p, true);
$img = SITE_URL . '/images/' . $p['image'];
$days = count($p['itinerary']);
$others = array_values(array_filter(all_packages(true), function ($o) use ($p) { return $o['slug'] !== $p['slug']; }));
// Show the closest packages by price first
usort($others, function ($a, $b) use ($p) { return abs($a['price'] - $p['price']) <=> abs($b['price'] - $p['price']); });
$others = array_slice($others, 0, 3);
$wa = 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode("Hi! I'd like to know more about the {$p['name']} package ({$p['nights']}).");

$itinList = [];
foreach ($p['itinerary'] as $i => $d) {
    $itinList[] = ['@type' => 'ListItem', 'position' => $i + 1, 'item' => ['@type' => 'TouristAttraction', 'name' => 'Day ' . ($i + 1) . ': ' . $d['title'], 'description' => $d['text']]];
}

page_head([
    'title' => "{$p['name']} ({$p['nights']}) | Sundarban Tour Package from " . inr($p['price']),
    'description' => mb_substr("{$p['short']} Stay at {$p['hotel']}, {$p['location']}. " . inr($p['price']) . " per person with meals, guide and permits.", 0, 158),
    'canonical' => $url,
    'image' => $img,
    'nav' => 'packages',
    'jsonld' => [
        [
            '@context' => 'https://schema.org', '@type' => 'TouristTrip',
            'name' => "{$p['name']} ({$p['nights']})", 'description' => $p['intro'],
            'image' => array_map(function ($g) { return SITE_URL . '/images/' . $g; }, $p['gallery']),
            'url' => $url, 'touristType' => $p['best_for'],
            'provider' => ['@type' => 'TravelAgency', 'name' => SITE_NAME, 'url' => SITE_URL . '/', 'telephone' => PHONE_TEL],
            'itinerary' => ['@type' => 'ItemList', 'numberOfItems' => $days, 'itemListElement' => $itinList],
            'offers' => ['@type' => 'Offer', 'price' => (string) $p['price'], 'priceCurrency' => 'INR', 'availability' => 'https://schema.org/InStock', 'url' => SITE_URL . booking_url($p)],
        ],
        [
            '@context' => 'https://schema.org', '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Packages', 'item' => SITE_URL . '/packages/'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $p['name'], 'item' => $url],
            ],
        ],
    ],
]);
?>
  <section class="pd-hero" style="--bg:url('/images/<?= e($p['image']) ?>')">
    <div class="pd-hero-inner">
      <div class="crumbs" role="navigation" aria-label="Breadcrumb"><a href="/">Home</a><span>›</span><a href="/packages/">Packages</a><span>›</span><b><?= e($p['name']) ?></b></div>
      <p class="pd-tags"><span class="tagx <?= strpos($p['category'], 'luxury') !== false ? 'lux' : 'bud' ?>"><?= e($p['tag']) ?></span><?php if ($p['badge']): ?><span class="pd-badge"><?= e($p['badge']) ?></span><?php endif; ?></p>
      <h1><?= e($p['name']) ?></h1>
      <p class="pd-short"><?= e($p['short']) ?></p>
      <ul class="pd-meta">
        <li>🗓 <?= e($p['nights']) ?></li>
        <li>🏨 <?= e($p['hotel']) ?> · <?= e($p['location']) ?></li>
        <li class="gold"><?= stars($p['stars']) ?></li>
        <li>💰 From <b><?= inr($p['price']) ?></b> / person</li>
      </ul>
      <div class="hero-btns">
        <a href="<?= e(booking_url($p)) ?>" class="btn">Book This Package</a>
        <a href="<?= e($wa) ?>" class="btn btn-ghost" target="_blank" rel="noopener">💬 Ask on WhatsApp</a>
      </div>
    </div>
  </section>

  <div class="pd-wrap">
    <div class="pd-main">
      <section class="pd-block reveal" id="overview">
        <p class="eyebrow dark">Overview</p>
        <h2>Your <em><?= e($p['nights']) ?></em> Sundarban journey</h2>
        <p class="pd-intro"><?= e($p['intro']) ?></p>
        <p class="pd-best">👥 <b>Best for:</b> <?= e($p['best_for']) ?></p>
        <ul class="pd-high">
          <?php foreach ($p['highlights'] as $h): ?><li><span>✦</span><?= e($h) ?></li><?php endforeach; ?>
        </ul>
      </section>

      <section class="pd-block reveal" id="gallery">
        <p class="eyebrow dark">Gallery</p>
        <h2>See where you'll <em>go</em></h2>
        <div class="pd-gallery">
          <?php foreach ($p['gallery'] as $i => $g): ?>
          <button type="button" class="pd-shot<?= $i === 0 ? ' big' : '' ?>" aria-label="Open photo <?= $i + 1 ?>"><img src="/images/<?= e($g) ?>" alt="<?= e($p['name']) ?> photo <?= $i + 1 ?>" loading="<?= $i < 2 ? 'eager' : 'lazy' ?>" decoding="async" /></button>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="pd-block reveal" id="itinerary">
        <p class="eyebrow dark">Day by day</p>
        <h2>Itinerary</h2>
        <ol class="pd-days">
          <?php foreach ($p['itinerary'] as $i => $d): ?>
          <li><span class="pd-day">Day <?= $i + 1 ?></span><h3><?= e($d['title']) ?></h3><p><?= e($d['text']) ?></p></li>
          <?php endforeach; ?>
        </ol>
      </section>

      <section class="pd-block reveal" id="inclusions">
        <p class="eyebrow dark">What you get</p>
        <h2>Inclusions &amp; <em>exclusions</em></h2>
        <div class="pd-inc">
          <div><h3>✅ Included</h3><ul><?php foreach ($p['includes'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div>
          <div class="no"><h3>✖ Not included</h3><ul><?php foreach ($p['excludes'] as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div>
        </div>
      </section>

      <section class="pd-block reveal" id="stay">
        <p class="eyebrow dark">Where you stay</p>
        <h2><?= e($p['hotel']) ?></h2>
        <div class="pd-stay">
          <img src="/images/<?= e($p['thumb']) ?>" alt="<?= e($p['room']) ?> at <?= e($p['hotel']) ?>" loading="lazy" decoding="async" />
          <div>
            <p class="gold"><?= stars($p['stars']) ?></p>
            <p>📍 <?= e($p['location']) ?>, Sundarbans</p>
            <p>🛏 <?= e($p['room']) ?></p>
            <ul class="amen dark"><?php foreach ($p['amenities'] as $a): ?><li><?= e($a) ?></li><?php endforeach; ?></ul>
          </div>
        </div>
      </section>
    </div>

    <aside class="pd-side">
      <div class="pd-card" data-price="<?= (int) $p['price'] ?>">
        <p class="pd-from">From</p>
        <p class="pd-price"><?= inr($p['price']) ?><span>/person</span></p>
        <p class="pd-sub"><?= e($p['nights']) ?> · twin sharing</p>
        <label for="pdGuests">Guests</label>
        <div class="pd-step">
          <button type="button" data-step="-1" aria-label="Fewer guests">−</button>
          <input id="pdGuests" type="number" min="1" max="20" value="2" inputmode="numeric" />
          <button type="button" data-step="1" aria-label="More guests">+</button>
        </div>
        <p class="pd-total">Estimated total <b id="pdTotal"><?= inr($p['price'] * 2) ?></b></p>
        <a href="<?= e(booking_url($p)) ?>&amp;guests=2" id="pdBook" data-base="<?= e(booking_url($p)) ?>" class="btn pd-btn">Reserve Now</a>
        <a href="<?= e($wa) ?>" class="pd-wa" target="_blank" rel="noopener">💬 Ask a question on WhatsApp</a>
        <ul class="pd-trust"><li>✔ Confirmed within 24 hours</li><li>✔ Meals, guide &amp; permits included</li><li>✔ Kolkata pickup on request</li></ul>
      </div>
    </aside>
  </div>

  <?php if ($others): ?>
  <section class="section rooms pd-more">
    <p class="eyebrow center">Keep exploring</p>
    <h2 class="title light">Similar <em>Packages</em></h2>
    <div class="room-grid pk-grid">
      <?php foreach ($others as $o) echo package_card($o); ?>
    </div>
    <p class="pk-note"><a href="/packages/" class="room-btn">See all packages →</a></p>
  </section>
  <?php endif; ?>

  <div class="pd-mobilebar">
    <div><b><?= inr($p['price']) ?></b><span>/person · <?= e($p['nights']) ?></span></div>
    <a href="<?= e(booking_url($p)) ?>" class="btn">Book Now</a>
  </div>
<?php page_foot();
