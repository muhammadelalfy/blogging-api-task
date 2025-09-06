<?php

/**
 * Temporary switch back to SQLite if PostgreSQL driver issues persist
 */

echo "Switching database configuration back to SQLite temporarily...\n";

$envFile = '.env';
$envContent = file_get_contents($envFile);

// Switch back to SQLite
$envContent = str_replace('DB_CONNECTION=pgsql', 'DB_CONNECTION=sqlite', $envContent);
$envContent = str_replace('DB_HOST=127.0.0.1', '# DB_HOST=127.0.0.1', $envContent);
$envContent = str_replace('DB_PORT=5432', '# DB_PORT=5432', $envContent);
$envContent = str_replace('DB_DATABASE=blogging_api', '# DB_DATABASE=blogging_api', $envContent);
$envContent = str_replace('DB_USERNAME=postgres', '# DB_USERNAME=postgres', $envContent);
$envContent = str_replace('DB_PASSWORD=', '# DB_PASSWORD=', $envContent);

file_put_contents($envFile, $envContent);

echo "✅ Switched to SQLite configuration\n";
echo "Run: php artisan config:clear\n";
echo "Then: php artisan migrate:fresh\n";
echo "\nOnce PostgreSQL driver is fixed, you can switch back using the PostgreSQL setup.\n";
