<?php
$content = file_get_contents('app/Http/Controllers/ClientController.php');

// Remove the QR code logic
$pattern = '/\/\/ Add the owner\'s GCash QR code if it exists\s+if\s*\(\s*\$application->gcash_qr_code\s*\)\s*{\s*\$application->gcash_qr_code\s*=\s*asset\s*\(\s*\$application->gcash_qr_code\s*\)\s*;\s*}/';
$replacement = '// GCash QR code display has been removed as per requirements';

$content = preg_replace($pattern, $replacement, $content);

file_put_contents('app/Http/Controllers/ClientController.php', $content);

echo "QR code logic removed successfully.\n";
?>