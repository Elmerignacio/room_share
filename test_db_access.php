<?php
// Simple test to check database access

// Include the autoloader
require_once 'vendor/autoload.php';

// Load the .env file
if (file_exists('.env')) {
    $env = parse_ini_file('.env');
    foreach ($env as $key => $value) {
        putenv("$key=$value");
    }
}

// Database configuration from .env
$db_host = getenv('DB_HOST') ?: 'localhost';
$db_port = getenv('DB_PORT') ?: '3306';
$db_database = getenv('DB_DATABASE') ?: 'room_share';
$db_username = getenv('DB_USERNAME') ?: 'root';
$db_password = getenv('DB_PASSWORD') ?: '';

try {
    // Create PDO connection
    $dsn = "mysql:host=$db_host;port=$db_port;dbname=$db_database;charset=utf8mb4";
    $pdo = new PDO($dsn, $db_username, $db_password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "Database connection successful!\n";
    
    // Test query to check if users table exists and has data
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "Users table has {$result['count']} records.\n";
    
    // Test a simple update
    if ($result['count'] > 0) {
        $stmt = $pdo->query("SELECT user_id, name FROM users LIMIT 1");
        $user = $stmt->fetch();
        echo "First user ID: {$user['user_id']}\n";
        echo "First user name: {$user['name']}\n";
        
        // Try to update the user
        $stmt = $pdo->prepare("UPDATE users SET updated_at = NOW() WHERE user_id = ?");
        $updated = $stmt->execute([$user['user_id']]);
        echo "Update successful: " . ($updated ? 'Yes' : 'No') . "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Trace: " . $e->getTraceAsString() . "\n";
}