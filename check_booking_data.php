<?php
// Simple script to check booking data
require_once 'vendor/autoload.php';

use Illuminate\Support\Facades\DB;

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Check bookings table data
echo "=== Bookings Table Data ===\n";
$bookings = DB::table('bookings')->select('booking_id', 'client_id', 'contact_number')->get();
foreach ($bookings as $booking) {
    echo "Booking ID: {$booking->booking_id}, Client ID: {$booking->client_id}, Contact Number: {$booking->contact_number}\n";
}

echo "\n=== Users Table Data ===\n";
$users = DB::table('users')->select('user_id', 'name', 'contact_number')->get();
foreach ($users as $user) {
    echo "User ID: {$user->user_id}, Name: {$user->name}, Contact Number: {$user->contact_number}\n";
}

echo "\n=== Booking Details with Client Info ===\n";
$bookingDetails = DB::table('bookings')
    ->join('addproperties', 'bookings.property_id', '=', 'addproperties.property_id')
    ->join('users as clients', 'bookings.client_id', '=', 'clients.user_id')
    ->select(
        'bookings.booking_id',
        'bookings.contact_number as booking_contact',
        'clients.name as client_name',
        'clients.contact_number as client_contact'
    )
    ->get();
    
foreach ($bookingDetails as $detail) {
    echo "Booking ID: {$detail->booking_id}\n";
    echo "  Booking Contact: {$detail->booking_contact}\n";
    echo "  Client Name: {$detail->client_name}\n";
    echo "  Client Contact: {$detail->client_contact}\n";
    echo "  ---\n";
}
?>