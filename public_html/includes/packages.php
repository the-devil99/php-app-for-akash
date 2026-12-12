<?php
/**
 * Package storage. Packages live in data/packages.json (edited from the admin panel).
 * If that file does not exist yet it is created from includes/packages-default.php.
 */

define('PACKAGES_FILE', DATA_DIR . '/packages.json');

function all_packages($onlyActive = false)
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        if (is_file(PACKAGES_FILE)) {
            $cache = json_decode((string) file_get_contents(PACKAGES_FILE), true) ?: [];
        }
        if (!$cache) {
            $cache = require __DIR__ . '/packages-default.php';
            save_packages($cache);
        }
    }
    if (!$onlyActive) return $cache;
    return array_values(array_filter($cache, function ($p) { return !empty($p['active']); }));
}

function save_packages(array $packages)
{
    ensure_data_dir();
    $tmp = PACKAGES_FILE . '.tmp';
    file_put_contents($tmp, json_encode(array_values($packages), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    rename($tmp, PACKAGES_FILE);
}

function find_package($slugOrName, $onlyActive = true)
{
    foreach (all_packages($onlyActive) as $p) {
        if ($p['slug'] === $slugOrName || $p['name'] === $slugOrName) return $p;
    }
    return null;
}

function package_url($p, $absolute = false)
{
    return ($absolute ? SITE_URL : '') . '/packages/' . $p['slug'];
}

function booking_url($p)
{
    return '/booking.html?package=' . rawurlencode($p['name']);
}

function inr($n)
{
    // Indian digit grouping: 1,23,456
    $n = (string) (int) $n;
    $last3 = substr($n, -3);
    $rest = substr($n, 0, -3);
    if ($rest !== '') $last3 = ',' . $last3;
    $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
    return '₹' . $rest . $last3;
}

function stars($n)
{
    $n = max(0, min(5, (int) $n));
    return str_repeat('★', $n) . str_repeat('☆', 5 - $n);
}

function slugify($text)
{
    $s = strtolower(trim($text));
    $s = str_replace('&', 'and', $s);
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-') ?: 'package';
}

/** Card markup used on the home page and the /packages page (same design as before). */
function package_card($p)
{
    $cat = e($p['category']);
    $isLux = strpos($p['category'], 'luxury') !== false;
    $url = e(package_url($p));
    ob_start(); ?>
      <article class="room pk<?= $p['badge'] ? ' featured' : '' ?> reveal" data-cat="<?= $cat ?>">
        <a class="room-img pk-link" href="<?= $url ?>" aria-label="View <?= e($p['name']) ?> details"><img decoding="async" loading="lazy" src="/images/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?> at <?= e($p['hotel']) ?>" /><span class="tagx <?= $isLux ? 'lux' : 'bud' ?>"><?= e($p['tag']) ?></span>
          <span class="pk-nights"><?= e($p['nights']) ?></span><?php if ($p['badge']): ?><span class="pk-badge"><?= e($p['badge']) ?></span><?php endif; ?></a>
        <div class="room-body">
          <img decoding="async" loading="lazy" class="pk-thumb" src="/images/<?= e($p['thumb']) ?>" alt="<?= e($p['room']) ?>" title="View the room" />
          <div class="room-top">
            <h3><a href="<?= $url ?>"><?= e($p['name']) ?></a></h3>
            <p class="rate"><?= inr($p['price']) ?><span>/person</span></p>
          </div>
          <p class="pk-stay">🏨 <b><?= e($p['hotel']) ?></b> · <?= e($p['location']) ?> <span class="stars-s"><?= stars($p['stars']) ?></span></p>
          <p class="pk-room">🛏 <?= e($p['room']) ?></p>
          <p><?= e($p['short']) ?></p>
          <ul class="amen">
            <?php foreach ($p['amenities'] as $a): ?><li><?= e($a) ?></li><?php endforeach; ?>
          </ul>
          <div class="pk-actions">
            <a href="<?= $url ?>" class="pk-more">View Details</a>
            <a href="<?= e(booking_url($p)) ?>" class="room-btn" data-pkg="<?= e($p['name']) ?>">Book Now →</a>
          </div>
        </div>
      </article>
<?php
    return ob_get_clean();
}