<?php
require __DIR__ . '/_auth.php';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="sundarban-bookings-' . date('Y-m-d') . '.csv"');
$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // so Excel shows ₹ and Bengali names correctly
fputcsv($out, ['Reference', 'Received', 'Status', 'Name', 'Phone', 'Email', 'Package', 'Nights', 'Travel date', 'Guests', 'Price per person', 'Estimated total', 'Special requests', 'Private note']);
foreach (all_bookings() as $b) {
    $row = [$b['ref'], $b['created_at'], BOOKING_STATUSES[$b['status']] ?? $b['status'], $b['name'], $b['phone'], $b['email'], $b['package'], $b['nights'], $b['travel_date'], $b['guests'], $b['price'], $b['total'], $b['notes'], $b['admin_note']];
    // stop spreadsheet formula injection
    $row = array_map(function ($v) { $v = (string) $v; return preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v; }, $row);
    fputcsv($out, $row);
}