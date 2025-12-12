<?php
// Simple test script to check if file upload works

echo "Testing file upload to tenant_profile directory...\n";

// Create a simple test file
$testContent = "This is a test file for tenant profile upload.";
$testFilePath = __DIR__ . '/test_upload.txt';

// Write test file
file_put_contents($testFilePath, $testContent);

// Try to move it to the tenant profile directory
$tenantProfileDir = __DIR__ . '/storage/app/public/tenant_profile';
$destinationPath = $tenantProfileDir . '/test_upload.txt';

// Ensure directory exists
if (!file_exists($tenantProfileDir)) {
    echo "Creating tenant profile directory...\n";
    mkdir($tenantProfileDir, 0755, true);
}

// Copy the test file
if (copy($testFilePath, $destinationPath)) {
    echo "File successfully copied to tenant profile directory!\n";
    
    // Check if file exists
    if (file_exists($destinationPath)) {
        echo "File confirmed in tenant profile directory.\n";
        echo "File size: " . filesize($destinationPath) . " bytes\n";
    } else {
        echo "ERROR: File not found in destination after copy.\n";
    }
} else {
    echo "ERROR: Failed to copy file to tenant profile directory.\n";
    
    // Check permissions
    if (is_writable($tenantProfileDir)) {
        echo "Directory is writable.\n";
    } else {
        echo "ERROR: Directory is not writable.\n";
    }
}

// Clean up
unlink($testFilePath);
echo "Test completed.\n";
?>