<?php
// Test script to check if we can update user records

require_once 'vendor/autoload.php';

// Load Laravel's bootstrap
$app = require_once 'bootstrap/app.php';

// Bootstrap the application
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

// Try to update a user record
try {
    $userId = 1; // Assuming user ID 1 exists
    
    $updated = DB::table('users')
        ->where('user_id', $userId)
        ->update([
            'updated_at' => now()
        ]);
    
    echo "Update successful. Rows affected: " . $updated . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}