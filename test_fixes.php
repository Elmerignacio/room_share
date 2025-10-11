<?php
// Test script to verify our fixes

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Testing our fixes...\n";

// Test 1: Try to run the problematic query
echo "\nTest 1: Testing the fixed query...\n";
try {
    // This is the kind of query that was failing before
    $result = DB::table('messages')
        ->leftJoin('users', 'messages.user_id', '=', 'users.user_id')
        ->select(
            'users.email as owner_email',
            'users.name as owner_name',
            DB::raw('MAX(messages.created_at) as last_message_time'),
            DB::raw('COUNT(CASE WHEN messages.is_read = 0 AND messages.sender_type = "owner" THEN 1 END) as unread_count')
        )
        ->where('messages.sender_type', 'owner')
        ->groupBy('users.email', 'users.name')
        ->limit(1)
        ->get();
    
    echo "PASS: Query executed successfully\n";
    echo "Result: " . json_encode($result) . "\n";
} catch (Exception $e) {
    echo "FAIL: " . $e->getMessage() . "\n";
}

echo "\nTest completed.\n";