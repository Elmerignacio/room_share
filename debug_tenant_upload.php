<?php
// Debug script to check tenant profile upload process

echo "Debugging tenant profile upload process...\n";

// Check if storage directories exist
$storageBase = __DIR__ . '/storage/app/public';
$tenantDir = $storageBase . '/tenant_profile';

echo "Storage base: $storageBase\n";
echo "Tenant directory: $tenantDir\n";

// Check base storage directory
if (file_exists($storageBase)) {
    echo "Storage base directory exists.\n";
} else {
    echo "ERROR: Storage base directory does not exist.\n";
}

// Check tenant profile directory
if (file_exists($tenantDir)) {
    echo "Tenant profile directory exists.\n";
    
    // Check if it's writable
    if (is_writable($tenantDir)) {
        echo "Tenant profile directory is writable.\n";
    } else {
        echo "WARNING: Tenant profile directory is not writable.\n";
    }
    
    // List existing files
    $files = scandir($tenantDir);
    echo "Existing files in tenant profile directory: " . (count($files) - 2) . "\n";
    foreach ($files as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "  - $file\n";
        }
    }
} else {
    echo "Tenant profile directory does not exist. Creating...\n";
    if (mkdir($tenantDir, 0755, true)) {
        echo "Tenant profile directory created successfully.\n";
    } else {
        echo "ERROR: Failed to create tenant profile directory.\n";
    }
}

// Check public symlink
$publicLink = __DIR__ . '/public/storage';
$tenantPublicLink = $publicLink . '/tenant_profile';

echo "\nChecking public symlinks:\n";
echo "Public link base: $publicLink\n";
echo "Tenant public link: $tenantPublicLink\n";

if (file_exists($publicLink)) {
    echo "Public storage directory exists.\n";
} else {
    echo "Public storage directory does not exist.\n";
}

if (file_exists($tenantPublicLink)) {
    echo "Tenant public link exists.\n";
} else {
    echo "Tenant public link does not exist.\n";
}

echo "Debug completed.\n";
?>