<?php
// Simulate the upload process to see what might be going wrong

echo "Simulating tenant profile upload process...\n";

// Simulate having a file
$testImagePath = __DIR__ . '/test_image.jpg';
$testImageData = base64_decode('/9j/4AAQSkZJRgABAQEAYABgAAD/2wBDAAEBAQEBAQECAQECAQEBAQICAgICAgQDAwMDAwQEBAQEAwUFBQYKBgYGBgYKCggICAgICQoKCgoKCwsLCwwMDAz/2wBDAQEBAQEBAQIBAQICAgECAgMDAwMDAwQEBAQEAwUFBQYKBgYGBgYKCggICAgICQoKCgoKCwsLCwwMDAz/wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIRAxEAPwCdABmX/9k='); // Very small JPEG

// Create test image file
file_put_contents($testImagePath, $testImageData);

// Simulate the controller process
$userId = 123;
$firstName = "John";
$lastName = "Doe";
$email = "john.doe@example.com";
$phone = "123-456-7890";

// Handle profile picture upload simulation
$profilePicturePath = null;

// Check if we have a file (simulating $request->hasFile('profile_picture'))
if (file_exists($testImagePath)) {
    echo "File found, simulating upload...\n";
    
    // Get file info (simulating $request->file('profile_picture'))
    $fileInfo = pathinfo($testImagePath);
    $extension = 'jpg'; // Simulating $profilePicture->getClientOriginalExtension()
    $profilePictureName = 'profile_' . time() . '_' . $userId . '.' . $extension;
    
    echo "Generated filename: $profilePictureName\n";
    
    // Store the file in the tenant_profile directory using Laravel's storage system
    $tenantProfileDir = __DIR__ . '/storage/app/public/tenant_profile';
    
    // Ensure directory exists
    if (!file_exists($tenantProfileDir)) {
        mkdir($tenantProfileDir, 0755, true);
    }
    
    // Copy the file to the destination (simulating storeAs)
    $destinationPath = $tenantProfileDir . '/' . $profilePictureName;
    if (copy($testImagePath, $destinationPath)) {
        echo "File successfully copied to: $destinationPath\n";
        $profilePicturePath = 'storage/tenant_profile/' . $profilePictureName;
        echo "Profile picture path set to: $profilePicturePath\n";
    } else {
        echo "ERROR: Failed to copy file\n";
    }
} else {
    echo "No file to upload\n";
}

// Combine first and last name
$fullName = $firstName . ' ' . $lastName;
echo "Full name: $fullName\n";

// Update user data simulation
$updateData = [
    'name' => $fullName,
    'email' => $email,
    'contact_number' => $phone,
    'updated_at' => date('Y-m-d H:i:s')
];

// Only update profile picture if a new one was uploaded
if ($profilePicturePath) {
    $updateData['profile_picture'] = $profilePicturePath;
    echo "Adding profile picture to update data\n";
}

print_r($updateData);

// Clean up
unlink($testImagePath);

echo "Simulation completed.\n";
?>