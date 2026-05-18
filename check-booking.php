<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;

$booking = Booking::with('user')->find(250);

if ($booking) {
    echo "\nBooking #250:\n";
    echo "  User ID: " . ($booking->user_id ?? 'None') . "\n";
    echo "  Customer Name: " . ($booking->customer_name ?? 'None') . "\n";
    echo "  Phone Number (booking): " . ($booking->phone_number ?? 'None') . "\n";
    
    if ($booking->user) {
        echo "  User Name: " . $booking->user->name . "\n";
        echo "  User Phone: " . ($booking->user->phone ?? 'None') . "\n";
    } else {
        echo "  User: No user associated\n";
    }
    
    echo "\n";
} else {
    echo "Booking #250 not found\n";
}

