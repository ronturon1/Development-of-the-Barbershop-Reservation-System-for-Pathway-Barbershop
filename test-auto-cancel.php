<?php

// Quick test script for auto-cancellation
require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;
use Carbon\Carbon;

echo "\n========================================\n";
echo "  AUTO-CANCEL TEST\n";
echo "========================================\n\n";

// Find today's confirmed bookings
$booking = Booking::where('status', 'confirmed')
    ->whereDate('appointment_date', today())
    ->orderBy('appointment_time', 'desc')
    ->first();

if (!$booking) {
    echo "❌ No confirmed bookings found for today.\n";
    echo "Please create a booking first!\n\n";
    exit;
}

echo "Found Booking:\n";
echo "  ID: #{$booking->id}\n";
echo "  Time: {$booking->appointment_time}\n";
echo "  Status: {$booking->status}\n\n";

// Change the time to 15 minutes ago
$newTime = Carbon::now()->subMinutes(15);
$booking->appointment_date = today();
$booking->appointment_time = $newTime->format('H:i:s');
$booking->save();

echo "✅ Changed booking time to: {$booking->appointment_time}\n";
echo "   (15 minutes ago - should auto-cancel)\n\n";

echo "Now run this command to test:\n";
echo "  php artisan bookings:check-late\n\n";

echo "========================================\n\n";

