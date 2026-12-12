<?php
/**
 * Booking storage. Every booking is saved in data/bookings.json (no database needed)
 * and can be managed from the admin panel.
 */

define('BOOKINGS_FILE', DATA_DIR . '/bookings.json');
define('BOOKING_STATUSES', ['new' => 'New', 'contacted' => 'Contacted', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled']);

/** Run $fn with the bookings list under an exclusive lock; save if $fn returns an array. */
function with_bookings(callable $fn)
{
    ensure_data_dir();
    $fh = fopen(BOOKINGS_FILE, 'c+');
    if (!$fh) throw new RuntimeException('Cannot open bookings file');
    flock($fh, LOCK_EX);
    $raw = stream_get_contents($fh);
    $list = $raw ? (json_decode($raw, true) ?: []) : [];
    $result = $fn($list);
    if (is_array($result)) {
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, json_encode(array_values($result), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        fflush($fh);
    }
    flock($fh, LOCK_UN);
    fclose($fh);
    return $result;
}

function all_bookings()
{
    if (!is_file(BOOKINGS_FILE)) return [];
    $list = json_decode((string) file_get_contents(BOOKINGS_FILE), true) ?: [];
    usort($list, function ($a, $b) { return strcmp($b['created_at'], $a['created_at']); });
    return $list;
}

function new_booking_ref()
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $ref = 'SRV-' . date('ymd') . '-';
    for ($i = 0; $i < 4; $i++) $ref .= $chars[random_int(0, strlen($chars) - 1)];
    return $ref;
}

function booking_whatsapp_text(array $b)
{
    $lines = [
        "🐅 *New Sundarban Booking* ({$b['ref']})",
        '',
        "*Package:* {$b['package']}",
        '*Travel date:* ' . date('j M Y', strtotime($b['travel_date'])),
        "*Guests:* {$b['guests']}",
        '*Estimated total:* ' . inr($b['total']),
        '',
        "*Name:* {$b['name']}",
        "*Phone:* {$b['phone']}",
        "*Email:* {$b['email']}",
    ];
    if ($b['notes'] !== '') $lines[] = "*Special requests:* {$b['notes']}";
    return implode("\n", $lines);
}

/** WhatsApp link to chat with the guest from the admin panel (assumes India if no country code). */
function guest_whatsapp_url(array $b)
{
    $digits = preg_replace('/\D/', '', $b['phone']);
    if (strlen($digits) === 10) $digits = '91' . $digits;
    $msg = "Hi {$b['name']}, thank you for booking the {$b['package']} package with " . SITE_NAME . " (ref {$b['ref']}).";
    return 'https://wa.me/' . $digits . '?text=' . rawurlencode($msg);
}

function client_ip()
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}

/** Allow at most $max requests per IP in $seconds. */
function rate_limited($max = 5, $seconds = 600)
{
    ensure_data_dir();
    $file = DATA_DIR . '/ratelimit.json';
    $fh = fopen($file, 'c+');
    flock($fh, LOCK_EX);
    $data = json_decode((string) stream_get_contents($fh), true) ?: [];
    $now = time();
    foreach ($data as $ip => $times) {
        $data[$ip] = array_values(array_filter($times, function ($t) use ($now, $seconds) { return $t > $now - $seconds; }));
        if (!$data[$ip]) unset($data[$ip]);
    }
    $key = hash('sha256', client_ip());
    $blocked = count($data[$key] ?? []) >= $max;
    if (!$blocked) $data[$key][] = $now;
    ftruncate($fh, 0); rewind($fh); fwrite($fh, json_encode($data));
    flock($fh, LOCK_UN); fclose($fh);
    return $blocked;
}