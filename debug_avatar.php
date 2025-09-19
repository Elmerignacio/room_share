<?php
// Simple debug script to check avatar paths
echo "Checking avatar paths...\n";

// Check if uploads directory exists
if (is_dir('public/uploads')) {
    echo "Uploads directory exists\n";
    $files = scandir('public/uploads');
    echo "Found " . (count($files) - 2) . " files in uploads directory\n";
    
    // Show first few files
    foreach (array_slice($files, 0, 5) as $file) {
        if ($file !== '.' && $file !== '..') {
            echo "  - $file\n";
        }
    }
} else {
    echo "Uploads directory does not exist\n";
}

// Check a sample URL
$sampleAvatar = '1757067662_68bab98ed5a37_download (2).jpg';
$fullPath = 'public/uploads/' . $sampleAvatar;
$url = 'uploads/' . $sampleAvatar;

echo "Sample avatar: $sampleAvatar\n";
echo "Full path: $fullPath\n";
echo "URL path: $url\n";
echo "File exists: " . (file_exists($fullPath) ? 'YES' : 'NO') . "\n";