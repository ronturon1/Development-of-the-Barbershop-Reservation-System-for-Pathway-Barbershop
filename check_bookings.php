<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Check guest bookings
$guestBookings = DB::table('bookings')
    ->whereNull('user_id')
    ->get(['id', 'appointment_date', 'appointment_time', 'status', 'customer_name']);

echo "Guest Bookings (Total: " . $guestBookings->count() . "):\n";

echo json_encode($guestBookings, JSON_PRETTY_PRINT);

// Check all bookings count
echo "\n\nAll Bookings Count: " . DB::table('bookings')->count() . "\n";

// Check database connection
try {
    DB::connection()->getPdo();
    echo "Database connection OK\n";
} catch (\Exception $e) {
    echo "Database connection failed: " . $e->getMessage() . "\n";
}
