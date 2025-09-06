<?php

/**
 * PostgreSQL Driver Diagnostic Script
 */

echo "=== PostgreSQL Driver Diagnostic ===\n\n";

// Check if PDO is available
if (extension_loaded('pdo')) {
    echo "✅ PDO extension is loaded\n";
} else {
    echo "❌ PDO extension is NOT loaded\n";
}

// Check available PDO drivers
$drivers = PDO::getAvailableDrivers();
echo "\nAvailable PDO drivers:\n";
foreach ($drivers as $driver) {
    echo "  - $driver\n";
}

// Check specifically for PostgreSQL
if (in_array('pgsql', $drivers)) {
    echo "\n✅ PostgreSQL driver (pgsql) is available\n";
} else {
    echo "\n❌ PostgreSQL driver (pgsql) is NOT available\n";
    echo "\nTo fix this in Laragon:\n";
    echo "1. Right-click Laragon tray icon\n";
    echo "2. Go to PHP → Extensions\n";
    echo "3. Enable 'pdo_pgsql' and 'pgsql'\n";
    echo "4. Restart Laragon\n\n";
    echo "Or manually edit php.ini:\n";
    echo "- Find php.ini file in C:\\laragon\\bin\\php\\php-8.x.x\\php.ini\n";
    echo "- Uncomment these lines:\n";
    echo "  extension=pdo_pgsql\n";
    echo "  extension=pgsql\n";
    echo "- Restart Apache/Nginx\n";
}

// Test database connection
echo "\n=== Testing Database Connection ===\n";

try {
    $dsn = "pgsql:host=127.0.0.1;port=5432;dbname=blogging_api";
    $username = 'postgres';
    $password = '';
    
    $pdo = new PDO($dsn, $username, $password);
    echo "✅ PostgreSQL connection successful!\n";
} catch (PDOException $e) {
    echo "❌ PostgreSQL connection failed: " . $e->getMessage() . "\n";
    
    if (strpos($e->getMessage(), 'could not find driver') !== false) {
        echo "\n🔧 SOLUTION: Enable PostgreSQL extensions in Laragon\n";
    } elseif (strpos($e->getMessage(), 'Connection refused') !== false) {
        echo "\n🔧 SOLUTION: Start PostgreSQL service in Laragon\n";
    } elseif (strpos($e->getMessage(), 'authentication failed') !== false) {
        echo "\n🔧 SOLUTION: Check PostgreSQL credentials\n";
    }
}

echo "\n=== Current PHP Configuration ===\n";
echo "PHP Version: " . PHP_VERSION . "\n";
echo "PHP Extensions Directory: " . ini_get('extension_dir') . "\n";
echo "PHP Configuration File: " . php_ini_loaded_file() . "\n";
