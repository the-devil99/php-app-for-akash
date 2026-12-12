<?php
require __DIR__ . '/_auth.php';

$packages = all_packages();
$lines = function ($v) { return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $v)), 'strlen')); };
$images = array_values(array_filter(array_map('basename', glob(dirname(__DIR__) . '/images/*') ?: []), function ($f) { return preg_match('/\.(jpe?g|png|webp)$/i', $f); }));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = (string) ($_POST['action'] ?? '');
    $slug = (string) ($_POST['slug'] ?? '');
    $idx = null;
    foreach ($packages as $i => $p) if ($p['slug'] === $slug) $idx = $i;

    if ($action === 'toggle' && $idx !== null) {
        $packages[$idx]['active'] = empty($packages[$idx]['active']);
        flash($packages[$idx]['name'] . ($packages[$idx]['active'] ? ' is now visible on the website.' : ' is now hidden from the website.'));
    } elseif ($action === 'delete' && $idx !== null) {
        flash($packages[$idx]['name'] . ' deleted.');
        array_splice($packages, $idx, 1);
    } elseif (in_array($action, ['up', 'down'], true) && $idx !== null) {
        $j = $action === 'up' ? $idx - 1 : $idx + 1;
        if (isset($packages[$j])) { [$packages[$idx], $packages[$j]] = [$packages[$j], $packages[$idx]]; }
    } elseif ($action === 'save') {
        $f = function ($k, $max = 300) { return mb_substr(trim((string) ($_POST[$k] ?? '')), 0, $max); };
        $itin = [];
        foreach ($lines($_POST['itinerary'] ?? '') as $l) {
            $parts = array_map('trim', explode('|', $l, 2));
            $itin[] = ['title' => $parts[0], 'text' => $parts[1] ?? ''];
        }
        $cats = array_values(array_intersect((array) ($_POST['category'] ?? []), ['budget', 'luxury', 'village']));
        $p = [
            'slug' => '', 'name' => $f('name', 80), 'active' => !empty($_POST['active']),
            'price' => max(0, (int) $_POST['price']), 'nights' => $f('nights', 20),
            'category' => implode(' ', $cats ?: ['budget']), 'tag' => $f('tag', 30), 'badge' => $f('badge', 30),
            'hotel' => $f('hotel', 80), 'location' => $f('location', 60), 'stars' => max(1, min(5, (int) $_POST['stars'])),
            'room' => $f('room', 80), 'image' => basename($f('image', 120)), 'thumb' => basename($f('thumb', 120)),
            'gallery' => array_map('basename', $lines($_POST['gallery'] ?? '')),
            'short' => $f('short', 300), 'intro' => $f('intro', 2000),
            'amenities' => array_slice($lines($_POST['amenities'] ?? ''), 0, 6),
            'highlights' => $lines($_POST['highlights'] ?? ''), 'itinerary' => $itin,
            'includes' => $lines($_POST['includes'] ?? ''), 'excludes' => $lines($_POST['excludes'] ?? ''),
            'best_for' => $f('best_for', 150),
        ];
        $err = '';
        if ($p['name'] === '' || $p['price'] < 1 || $p['nights'] === '') $err = 'Name, price and nights are required.';
        // Keep the web address when editing; make a new one for new packages
        $base = $idx !== null ? $packages[$idx]['slug'] : slugify($p['name']);
        $p['slug'] = $base;
        if ($idx === null) {
            $n = 2;
            while (array_filter($packages, function ($x) use ($p) { return $x['slug'] === $p['slug']; })) $p['slug'] = $base . '-' . $n++;
        }
        foreach ($packages as $i => $x) if ($i !== $idx && $x['name'] === $p['name']) $err = 'Another package already has this name.';
        if (!$p['gallery']) $p['gallery'] = array_values(array_filter([$p['image'], $p['thumb']]));
        if ($err) { flash($err); header('Location: /admin/packages.php?edit=' . rawurlencode($slug ?: 'new')); exit; }
        if ($idx === null) $packages[] = $p; else $packages[$idx] = $p;
        flash($p['name'] . ' saved.');
    }
    save_packages($packages);
    header('Location: /admin/packages.php'); exit;
}

$edit = $_GET['edit'] ?? null;
if ($edit !== null) {
    $p = null;
    foreach ($packages as $x) if ($x['slug'] === $edit) $p = $x;
    if (!$p && isset($_GET['copy'])) foreach ($packages as $x) if ($x['slug'] === $_GET['copy']) { $p = $x; $p['slug'] = ''; $p['name'] .= ' (copy)'; }
    if (!$p) $p = ['slug' => '', 'name' => '', 'active' => true, 'price' => '', 'nights' => '2N / 3D', 'category' => 'budget', 'tag' => 'Affordable', 'badge' => '',
        'hotel' => '', 'location' => '', 'stars' => 4, 'room' => '', 'image' => '', 'thumb' => '', 'gallery' => [], 'short' => '', 'intro' => '',
        'amenities' => [], 'highlights' => [], 'itinerary' => [], 'includes' => [], 'excludes' => [], 'best_for' => ''];
    $isNew = $p['slug'] === '';
    $cats = explode(' ', $p['category']);
    admin_head($isNew ? 'New package' : 'Edit ' . $p['name']); ?>
    <p><a href="/admin/packages.php">← All packages</a></p>
    <h1><?= $isNew ? 'New package' : 'Edit ' . e($p['name']) ?></h1>
    <?php if (!$isNew): ?><p class="muted">Web address: <a href="<?= e(package_url($p)) ?>" target="_blank"><?= e(package_url($p, true)) ?></a> (stays the same even if you rename the package)</p><?php endif; ?>
    <datalist id="imgs"><?php foreach ($images as $im): ?><option value="<?= e($im) ?>"><?php endforeach; ?></datalist>
    <form method="post" class="pk-form">
      <?= csrf_field() ?><input type="hidden" name="action" value="save"><input type="hidden" name="slug" value="<?= e($p['slug']) ?>">
      <fieldset><legend>Basics</legend>
        <label class="wide">Package name *<input name="name" value="<?= e($p['name']) ?>" required maxlength="80"></label>
        <label>Price per person (₹) *<input type="number" name="price" min="1" value="<?= e($p['price']) ?>" required></label>
        <label>Nights / days *<input name="nights" value="<?= e($p['nights']) ?>" required placeholder="2N / 3D"></label>
        <label>Label on photo<input name="tag" value="<?= e($p['tag']) ?>" placeholder="Affordable, Luxury, Family…"></label>
        <label>Badge (optional)<input name="badge" value="<?= e($p['badge']) ?>" placeholder="★ Most Loved"></label>
        <div class="checks">Filters:
          <?php foreach (['budget' => 'Affordable', 'luxury' => 'Luxury', 'village' => 'Village'] as $k => $l): ?>
            <label><input type="checkbox" name="category[]" value="<?= $k ?>"<?= in_array($k, $cats, true) ? ' checked' : '' ?>> <?= $l ?></label>
          <?php endforeach; ?>
          <label><input type="checkbox" name="active" value="1"<?= !empty($p['active']) ? ' checked' : '' ?>> Show on website</label>
        </div>
      </fieldset>
      <fieldset><legend>Stay</legend>
        <label>Hotel / resort<input name="hotel" value="<?= e($p['hotel']) ?>"></label>
        <label>Location<input name="location" value="<?= e($p['location']) ?>"></label>
        <label>Stars<select name="stars"><?php for ($s = 5; $s >= 1; $s--): ?><option<?= (int) $p['stars'] === $s ? ' selected' : '' ?>><?= $s ?></option><?php endfor; ?></select></label>
        <label>Room type<input name="room" value="<?= e($p['room']) ?>"></label>
      </fieldset>
      <fieldset><legend>Photos <small>(file names from your images folder)</small></legend>
        <label>Main photo<input name="image" list="imgs" value="<?= e($p['image']) ?>"></label>
        <label>Room photo<input name="thumb" list="imgs" value="<?= e($p['thumb']) ?>"></label>
        <label class="wide">Gallery photos (one per line)<textarea name="gallery" rows="5"><?= e(implode("\n", $p['gallery'])) ?></textarea></label>
      </fieldset>
      <fieldset><legend>Text</legend>
        <label class="wide">Short description (on the package card)<textarea name="short" rows="2" maxlength="300"><?= e($p['short']) ?></textarea></label>
        <label class="wide">Full introduction (package page)<textarea name="intro" rows="5"><?= e($p['intro']) ?></textarea></label>
        <label class="wide">Best for<input name="best_for" value="<?= e($p['best_for']) ?>"></label>
        <label>Card features (one per line, up to 6, emojis welcome)<textarea name="amenities" rows="5"><?= e(implode("\n", $p['amenities'])) ?></textarea></label>
        <label>Highlights (one per line)<textarea name="highlights" rows="5"><?= e(implode("\n", $p['highlights'])) ?></textarea></label>
        <label class="wide">Itinerary: one day per line as <b>Title | what happens</b><textarea name="itinerary" rows="6"><?= e(implode("\n", array_map(function ($d) { return $d['title'] . ' | ' . $d['text']; }, $p['itinerary']))) ?></textarea></label>
        <label>Included (one per line)<textarea name="includes" rows="5"><?= e(implode("\n", $p['includes'])) ?></textarea></label>
        <label>Not included (one per line)<textarea name="excludes" rows="5"><?= e(implode("\n", $p['excludes'])) ?></textarea></label>
      </fieldset>
      <div class="actions"><button class="b gold">Save package</button> <a class="b ghost" href="/admin/packages.php">Cancel</a></div>
    </form>
    <?php admin_foot(); exit;
}

admin_head('Packages'); ?>
<div class="head-row"><h1>Packages</h1><a class="b gold" href="/admin/packages.php?edit=new">+ Add package</a></div>
<p class="muted">Changes show on the home page, the packages page, each package page and the booking form straight away.</p>
<div class="pk-table">
<?php foreach ($packages as $i => $p): ?>
  <div class="pk-row<?= empty($p['active']) ? ' off' : '' ?>">
    <img src="/images/<?= e($p['image']) ?>" alt="">
    <div class="pk-info">
      <b><?= e($p['name']) ?></b>
      <span><?= e($p['nights']) ?> · <?= inr($p['price']) ?>/person · <?= e($p['hotel']) ?><?= empty($p['active']) ? ' · <em>Hidden</em>' : '' ?></span>
    </div>
    <form method="post" class="pk-btns">
      <?= csrf_field() ?><input type="hidden" name="slug" value="<?= e($p['slug']) ?>">
      <button class="b ghost sm" name="action" value="up" title="Move up"<?= $i === 0 ? ' disabled' : '' ?>>↑</button>
      <button class="b ghost sm" name="action" value="down" title="Move down"<?= $i === count($packages) - 1 ? ' disabled' : '' ?>>↓</button>
      <a class="b sm" href="/admin/packages.php?edit=<?= e($p['slug']) ?>">Edit</a>
      <a class="b ghost sm" href="/admin/packages.php?edit=&amp;copy=<?= e($p['slug']) ?>">Copy</a>
      <button class="b ghost sm" name="action" value="toggle"><?= empty($p['active']) ? 'Show' : 'Hide' ?></button>
      <a class="b ghost sm" href="<?= e(package_url($p)) ?>" target="_blank">View ↗</a>
      <button class="b danger sm" name="action" value="delete" onclick="return confirm('Delete <?= e(addslashes($p['name'])) ?>? This cannot be undone.')">Delete</button>
    </form>
  </div>
<?php endforeach; ?>
</div>
<?php admin_foot();