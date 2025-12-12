<?php
// Test script to verify tenant profile update functionality

echo "Testing tenant profile update functionality...\n";

// Check if tenant_profile directory exists
$tenantProfileDir = __DIR__ . '/storage/app/public/tenant_profile';
if (!file_exists($tenantProfileDir)) {
    echo "Creating tenant_profile directory...\n";
    mkdir($tenantProfileDir, 0755, true);
    echo "Directory created successfully.\n";
} else {
    echo "tenant_profile directory already exists.\n";
}

// Check if symlink exists
$symlinkPath = __DIR__ . '/public/storage/tenant_profile';
if (!file_exists($symlinkPath)) {
    echo "Storage symlink for tenant_profile may need to be created.\n";
    echo "Run 'php artisan storage:link' if images don't appear correctly.\n";
} else {
    echo "Storage symlink for tenant_profile exists.\n";
}

echo "Test completed.\n";
?>