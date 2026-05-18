<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;
use Carbon\Carbon;

echo "\n========================================\n";
echo "  TEST SMS FIX\n";
echo "========================================\n\n";

// Reset booking #250 for testing
$booking = Booking::find(250);

if ($booking) {
    $booking->status = 'confirmed';
    $booking->cancelled_at = null;
    $booking->cancellation_reason = null;
    $booking->appointment_time = Carbon::now()->subMinutes(15)->format('H:i:s');
    $booking->save();
    
    echo "✅ Booking #250 reset for testing\n";
    echo "  Status: confirmed\n";
    echo "  Time: " . $booking->appointment_time . " (15 mins ago)\n";
    echo "  Phone: " . $booking->phone_number . "\n\n";
    
    echo "Now run: php artisan bookings:check-late\n";
    echo "SMS should be sent this time!\n\n";
} else {
    echo "❌ Booking #250 not found\n\n";
}

echo "========================================\n\n";

