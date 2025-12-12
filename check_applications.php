<?php
require_once 'vendor/autoload.php';

// Load Laravel's bootstrap
$app = require_once 'bootstrap/app.php';

// Bootstrap the application
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Use the DB facade to query applications
$applications = Illuminate\Support\Facades\DB::table('applications')->get();

echo "Found " . count($applications) . " applications:\n";

foreach ($applications as $app) {
    echo "ID: {$app->application_id}, Status: {$app->status}\n";
}