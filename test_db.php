<?php
// Test script to check database connection

// Load Laravel's bootstrap
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    // Test database connection
    $pdo = DB::connection()->getPdo();
    echo "Database connection successful!\n";
    
    // Test if we can query the users table
    $users = DB::table('users')->count();
    echo "Users table has {$users} records.\n";
    
    // Test a simple update
    if ($users > 0) {
        $user = DB::table('users')->first();
        echo "First user ID: {$user->user_id}\n";
        echo "First user name: {$user->name}\n";
        
        // Try to update the user
        $updated = DB::table('users')
            ->where('user_id', $user->user_id)
            ->update(['updated_at' => now()]);
        echo "Update affected {$updated} rows.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}