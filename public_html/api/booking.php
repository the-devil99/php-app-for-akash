<?php
/**
 * POST /api/booking.php
 * Checks the booking, saves it to data/bookings.json, optionally emails you,
 * and returns the WhatsApp link the guest's browser opens next.
 */
require_once dirname(__DIR__) . '/includes/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function reply($code, array $body)
{
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(405, ['ok' => false, 'error' => 'Use POST.']);

$in = $_POST;
if (!$in) $in = json_decode((string) file_get_contents('php://input'), true) ?: [];
$get = function ($k, $max = 200) use ($in) {
    $v = isset($in[$k]) && is_scalar($in[$k]) ? trim((string) $in[$k]) : '';
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v);
    return mb_substr($v, 0, $max);
};

// Spam bots fill the hidden "website" field: pretend success, save nothing
if ($get('website') !== '') reply(200, ['ok' => true, 'ref' => new_booking_ref(), 'whatsapp_url' => 'https://wa.me/' . WHATSAPP_NUMBER]);

$b = [
    'name' => $get('name', 80),
    'email' => $get('email', 120),
    'phone' => $get('phone', 20),
    'package' => $get('package', 80),
    'travel_date' => $get('travelDate', 10),
    'guests' => (int) $get('guests', 3),
    'notes' => $get('notes', 1000),
];

$errors = [];
if (mb_strlen($b['name']) < 2) $errors['name'] = 'Please enter your full name.';
if (!filter_var($b['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Please enter a valid email address.';
if (!preg_match('/^[0-9+\s-]{10,16}$/', $b['phone'])) $errors['phone'] = 'Please enter a valid phone number.';
$pkg = find_package($b['package']);
if (!$pkg) $errors['package'] = 'Please choose a package.';
$d = DateTime::createFromFormat('Y-m-d', $b['travel_date']);
if (!$d || $d->format('Y-m-d') !== $b['travel_date'] || $b['travel_date'] <= date('Y-m-d')) $errors['travelDate'] = 'Please pick a travel date from tomorrow onwards.';
elseif ($b['travel_date'] > date('Y-m-d', strtotime('+2 years'))) $errors['travelDate'] = 'Please pick a date within the next 2 years.';
if ($b['guests'] < 1 || $b['guests'] > 20) $errors['guests'] = 'Guests must be between 1 and 20.';
if ($errors) reply(422, ['ok' => false, 'error' => reset($errors), 'fields' => $errors]);

if (rate_limited(5, 600)) reply(429, ['ok' => false, 'error' => 'Too many bookings from your connection. Please wait a few minutes or message us on WhatsApp.']);

$b = array_merge(['ref' => new_booking_ref()], $b, [
    'package_slug' => $pkg['slug'],
    'nights' => $pkg['nights'],
    'price' => (int) $pkg['price'],
    'total' => (int) $pkg['price'] * $b['guests'],
    'status' => 'new',
    'admin_note' => '',
    'created_at' => date('Y-m-d H:i:s'),
    'ip' => client_ip(),
]);

try {
    with_bookings(function ($list) use ($b) { $list[] = $b; return $list; });
} catch (Throwable $ex) {
    error_log('Booking save failed: ' . $ex->getMessage());
    // Still let the guest reach you on WhatsApp
}

$text = booking_whatsapp_text($b);

if (NOTIFY_EMAIL !== '' && filter_var(NOTIFY_EMAIL, FILTER_VALIDATE_EMAIL)) {
    $host = parse_url(SITE_URL, PHP_URL_HOST);
    $headers = "From: " . SITE_NAME . " <no-reply@{$host}>\r\nReply-To: {$b['email']}\r\nContent-Type: text/plain; charset=UTF-8";
    @mail(NOTIFY_EMAIL, "New booking {$b['ref']} – {$b['package']}", str_replace('*', '', $text) . "\n\nManage: " . SITE_URL . "/admin/", $headers);
}

reply(200, [
    'ok' => true,
    'ref' => $b['ref'],
    'total' => $b['total'],
    'whatsapp_url' => 'https://wa.me/' . WHATSAPP_NUMBER . '?text=' . rawurlencode($text),
]);