<?php
require_once __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/layout.php';
$list = all_packages(true);
$min = $list ? min(array_column($list, 'price')) : 0;

$items = [];
foreach ($list as $i => $p) {
    $items[] = ['@type' => 'ListItem', 'position' => $i + 1, 'url' => package_url($p, true), 'name' => $p['name']];
}
page_head([
    'title' => 'All Sundarban Tour Packages from ' . inr($min) . ' | ' . SITE_NAME,
    'description' => 'Compare every Sundarban tour package: budget trips from ' . inr($min) . ', village homestays, tiger trails, family weekends and luxury houseboats. Meals, guide and permits included.',
    'canonical' => SITE_URL . '/packages/',
    'nav' => 'packages',
    'jsonld' => [['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Sundarban Tour Packages', 'itemListElement' => $items]],
]);
?>
  <section class="pd-hero short" style="--bg:url('/images/forest-aerial.jpg')">
    <div class="pd-hero-inner center">
      <div class="crumbs" role="navigation" aria-label="Breadcrumb"><a href="/">Home</a><span>›</span><b>Packages</b></div>
      <h1>Sundarban <em>Tour Packages</em></h1>
      <p class="pd-short"><?= count($list) ?> handpicked journeys from <?= inr($min) ?> per person. Every package includes your stay, boat safaris, meals, guide and forest permits.</p>
    </div>
  </section>
  <section class="section rooms">
    <div class="filters room-filters">
      <button class="on" data-r="all">All Packages</button>
      <button data-r="luxury">✦ Luxury</button>
      <button data-r="budget">♥ Affordable</button>
      <button data-r="village">🏡 Village</button>
    </div>
    <div class="room-grid pk-grid">
      <?php foreach ($list as $p) echo package_card($p); ?>
    </div>
    <p class="pk-note">Prices per person on twin sharing · Kolkata pickup available on request</p>
  </section>
<?php page_foot();
