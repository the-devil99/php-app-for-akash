<?php
require __DIR__ . '/_auth.php';

// Update status / note, or delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $ref = (string) ($_POST['ref'] ?? '');
    $action = (string) ($_POST['action'] ?? '');
    with_bookings(function ($list) use ($ref, $action) {
        foreach ($list as $i => $b) {
            if ($b['ref'] !== $ref) continue;
            if ($action === 'delete') { unset($list[$i]); flash("Booking $ref deleted."); }
            if ($action === 'update') {
                $s = (string) ($_POST['status'] ?? 'new');
                if (isset(BOOKING_STATUSES[$s])) $list[$i]['status'] = $s;
                $list[$i]['admin_note'] = mb_substr(trim((string) ($_POST['admin_note'] ?? '')), 0, 500);
                flash("Booking $ref updated.");
            }
        }
        return $list;
    });
    header('Location: /admin/?' . http_build_query(array_intersect_key($_GET, ['status' => 1, 'q' => 1]))); exit;
}

$all = all_bookings();
$status = isset($_GET['status'], BOOKING_STATUSES[$_GET['status']]) ? $_GET['status'] : '';
$q = trim((string) ($_GET['q'] ?? ''));
$list = array_filter($all, function ($b) use ($status, $q) {
    if ($status && $b['status'] !== $status) return false;
    if ($q !== '') {
        $hay = mb_strtolower(implode(' ', [$b['ref'], $b['name'], $b['email'], $b['phone'], $b['package']]));
        if (mb_strpos($hay, mb_strtolower($q)) === false) return false;
    }
    return true;
});

$count = function ($s) use ($all) { return count(array_filter($all, function ($b) use ($s) { return $b['status'] === $s; })); };
$upcoming = count(array_filter($all, function ($b) { return in_array($b['status'], ['confirmed'], true) && $b['travel_date'] >= date('Y-m-d'); }));
$value = array_sum(array_map(function ($b) { return in_array($b['status'], ['confirmed', 'completed'], true) ? $b['total'] : 0; }, $all));

admin_head('Bookings'); ?>
<div class="stats">
  <div><b><?= count($all) ?></b><span>All bookings</span></div>
  <div class="hl"><b><?= $count('new') ?></b><span>New, need a reply</span></div>
  <div><b><?= $upcoming ?></b><span>Confirmed upcoming trips</span></div>
  <div><b><?= inr($value) ?></b><span>Confirmed + completed value</span></div>
</div>

<form class="bar" method="get">
  <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, phone, email, ref or package">
  <select name="status" onchange="this.form.submit()">
    <option value="">All statuses</option>
    <?php foreach (BOOKING_STATUSES as $k => $label): ?><option value="<?= $k ?>"<?= $status === $k ? ' selected' : '' ?>><?= $label ?> (<?= $count($k) ?>)</option><?php endforeach; ?>
  </select>
  <button class="b">Search</button>
  <a class="b ghost" href="/admin/export.php">⬇ Download CSV</a>
</form>

<?php if (!$list): ?>
  <p class="empty"><?= $all ? 'No bookings match your search.' : 'No bookings yet. New bookings from the website will appear here.' ?></p>
<?php endif; ?>

<div class="bookings">
<?php foreach ($list as $b): ?>
  <article class="bk st-<?= e($b['status']) ?>">
    <div class="bk-head">
      <div>
        <p class="ref"><?= e($b['ref']) ?> · <span>received <?= e(date('j M Y, g:i a', strtotime($b['created_at']))) ?></span></p>
        <h2><?= e($b['name']) ?></h2>
      </div>
      <span class="pill"><?= e(BOOKING_STATUSES[$b['status']] ?? $b['status']) ?></span>
    </div>
    <dl>
      <div><dt>Package</dt><dd><?= e($b['package']) ?> <small>(<?= e($b['nights']) ?>)</small></dd></div>
      <div><dt>Travel date</dt><dd><?= e(date('D, j M Y', strtotime($b['travel_date']))) ?></dd></div>
      <div><dt>Guests</dt><dd><?= (int) $b['guests'] ?></dd></div>
      <div><dt>Estimated total</dt><dd><?= inr($b['total']) ?></dd></div>
      <div><dt>Phone</dt><dd><a href="tel:<?= e($b['phone']) ?>"><?= e($b['phone']) ?></a></dd></div>
      <div><dt>Email</dt><dd><a href="mailto:<?= e($b['email']) ?>"><?= e($b['email']) ?></a></dd></div>
    </dl>
    <?php if ($b['notes'] !== ''): ?><p class="notes">💬 <?= nl2br(e($b['notes'])) ?></p><?php endif; ?>
    <form method="post" class="bk-edit">
      <?= csrf_field() ?><input type="hidden" name="ref" value="<?= e($b['ref']) ?>">
      <select name="status"><?php foreach (BOOKING_STATUSES as $k => $label): ?><option value="<?= $k ?>"<?= $b['status'] === $k ? ' selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select>
      <input name="admin_note" value="<?= e($b['admin_note']) ?>" placeholder="Private note (e.g. advance paid ₹2,000)">
      <button class="b gold" name="action" value="update">Save</button>
      <a class="b wa" href="<?= e(guest_whatsapp_url($b)) ?>" target="_blank" rel="noopener">WhatsApp guest</a>
      <button class="b danger" name="action" value="delete" onclick="return confirm('Delete booking <?= e($b['ref']) ?>? This cannot be undone.')">Delete</button>
    </form>
  </article>
<?php endforeach; ?>
</div>
<?php admin_foot();