<?php
/**
 * Sundarban River View – site settings
 * Change your details here once; every page picks them up automatically.
 */

// Your WhatsApp number: country code + number, digits only (no +, spaces or dashes).
// Bookings open a WhatsApp chat with this number.
define('WHATSAPP_NUMBER', '+918670657033');

// Phone number shown in the footer
define('PHONE_DISPLAY', '+91 86706 57033');   // how visitors see it
define('PHONE_TEL',     '+91 86706 57033');     // used for tap-to-call

define('CONTACT_EMAIL', 'sundarbanriverview@gmail.com');
define('ADDRESS_TEXT',  'Godkhali Jetty Road, Godkhali, West Bengal 743370');
define('SITE_NAME',     'Sundarban Explorer');
define('SITE_URL',      'https://sundarbanriverview.com');

// ---- Admin panel (yourdomain.com/admin) ----
// Pick your own strong password (at least 10 characters). The admin panel stays locked
// until you change it from 'CHANGE-ME'.
define('ADMIN_PASSWORD', 'ADMIN@12345');

// Optional: also email every new booking to this address (uses your hosting's built-in mail).
// Leave empty to turn off. Example: 'bookings@sundarbanriverview.com'
define('NOTIFY_EMAIL', 'sundarbanriverview@gmail.com');

// Folder where bookings and package edits are saved (blocked from browsers by data/.htaccess)
define('DATA_DIR', dirname(__DIR__) . '/data');

date_default_timezone_set('Asia/Kolkata');

// Safe output helper (escapes text before printing it into a page)
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function ensure_data_dir()
{
    if (!is_dir(DATA_DIR)) mkdir(DATA_DIR, 0755, true);
    $ht = DATA_DIR . '/.htaccess';
    if (!is_file($ht)) file_put_contents($ht, "Require all denied\n");
}

require_once __DIR__ . '/packages.php';
require_once __DIR__ . '/bookings.php';