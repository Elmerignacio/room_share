<?php
// Simple script to check for admin user with GCash QR code
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "room_share";

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check for admin users
    $stmt = $pdo->prepare("SELECT user_id, name, email, gcash_qr_code FROM users WHERE role = 'admin' LIMIT 1");
    $stmt->execute();
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin) {
        echo "Admin user found:\n";
        echo "ID: " . $admin['user_id'] . "\n";
        echo "Name: " . $admin['name'] . "\n";
        echo "Email: " . $admin['email'] . "\n";
        echo "GCash QR Code: " . ($admin['gcash_qr_code'] ?: 'None') . "\n";
    } else {
        echo "No admin user found.\n";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>