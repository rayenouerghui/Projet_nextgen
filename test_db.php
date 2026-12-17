<?php
// Database connection test file
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";

// Check PHP extensions
echo "<h2>PHP Extensions:</h2>";
echo "pdo: " . (extension_loaded('pdo') ? '✓' : '✗') . "<br>";
echo "pdo_mysql: " . (extension_loaded('pdo_mysql') ? '✓' : '✗') . "<br>";
echo "pdo_pgsql: " . (extension_loaded('pdo_pgsql') ? '✓' : '✗') . "<br>";

// Check environment variables
echo "<h2>Environment Variables:</h2>";
echo "DB_TYPE: " . getenv('DB_TYPE') . "<br>";
echo "DB_HOST: " . getenv('DB_HOST') . "<br>";
echo "DB_PORT: " . getenv('DB_PORT') . "<br>";
echo "DB_NAME: " . getenv('DB_NAME') . "<br>";
echo "DB_USER: " . getenv('DB_USER') . "<br>";
echo "DB_PASS: " . (getenv('DB_PASS') ? '***SET***' : 'NOT SET') . "<br>";

// Test connection
echo "<h2>Connection Test:</h2>";
try {
    require_once 'config/config.php';
    $pdo = config::getConnexion();
    echo "<strong style='color:green'>✓ Database connection successful!</strong><br>";
    
    // Test query
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetchColumn();
    echo "Database version: " . $version . "<br>";
} catch (Exception $e) {
    echo "<strong style='color:red'>✗ Connection failed:</strong> " . $e->getMessage() . "<br>";
}
