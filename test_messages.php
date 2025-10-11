<?php
// Test script to verify message functionality

require_once 'vendor/autoload.php';

// Bootstrap Laravel
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Test 1: Check if messages table exists
echo "Test 1: Checking if messages table exists...\n";
try {
    $exists = DB::schema()->hasTable('messages');
    echo $exists ? "PASS: Messages table exists\n" : "FAIL: Messages table does not exist\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

// Test 2: Check table structure
echo "\nTest 2: Checking messages table structure...\n";
try {
    $columns = DB::select('SHOW COLUMNS FROM messages');
    echo "PASS: Messages table has " . count($columns) . " columns\n";
    foreach ($columns as $column) {
        echo "  - {$column->Field} ({$column->Type})\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

// Test 3: Insert a test message
echo "\nTest 3: Inserting a test message...\n";
try {
    // First create a test user
    $userId = DB::table('users')->insertGetId([
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
        'role' => 'client',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    
    $testData = [
        'user_id' => $userId,
        'name' => 'Test Client',
        'message' => 'This is a test message',
        'sender_type' => 'client',
        'is_read' => false,
        'created_at' => now(),
        'updated_at' => now(),
    ];
    
    $result = DB::table('messages')->insert($testData);
    echo $result ? "PASS: Test message inserted successfully\n" : "FAIL: Failed to insert test message\n";
    
    // Retrieve the message
    $message = DB::table('messages')->where('user_id', $userId)->first();
    if ($message) {
        echo "PASS: Retrieved test message\n";
        echo "  Message: {$message->message}\n";
        echo "  Sender Type: {$message->sender_type}\n";
    } else {
        echo "FAIL: Could not retrieve test message\n";
    }
    
    // Clean up test message and user
    DB::table('messages')->where('user_id', $userId)->delete();
    DB::table('users')->where('user_id', $userId)->delete();
    echo "Cleaned up test message and user\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}

echo "\nTest completed.\n";