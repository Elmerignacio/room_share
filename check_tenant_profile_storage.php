<?php
// Script to check if tenant profile images are being saved in the correct location

echo "Checking tenant profile storage...\n";

// Define the paths
$storagePath = __DIR__ . '/storage/app/public/tenant_profile';
$publicPath = __DIR__ . '/public/storage/tenant_profile';

echo "Storage path: $storagePath\n";
echo "Public path: $publicPath\n";

// Check if directories exist
if (file_exists($storagePath)) {
    echo "Storage directory exists.\n";
    $files = scandir($storagePath);
    echo "Files in storage directory: " . (count($files) - 2) . "\n"; // Subtract 2 for . and ..
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "  - $file\n";
        }
    }
} else {
    echo "Storage directory does not exist.\n";
}

if (file_exists($publicPath)) {
    echo "Public symlink directory exists.\n";
    $files = scandir($publicPath);
    echo "Files in public directory: " . (count($files) - 2) . "\n"; // Subtract 2 for . and ..
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "  - $file\n";
        }
    }
} else {
    echo "Public symlink directory does not exist.\n";
}

echo "Check completed.\n";
?>