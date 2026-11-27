<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$config = config('database.connections.mysql');

echo "Laravel database configuration:\n";
echo "Host: " . $config['host'] . PHP_EOL;
echo "Database: " . $config['database'] . PHP_EOL;
echo "Username: " . $config['username'] . PHP_EOL;
echo "Password length: " . strlen($config['password'] ?? '') . PHP_EOL;
echo "DB URL configured: " . (!empty($config['url']) ? 'YES' : 'NO') . PHP_EOL;

try {
    DB::connection()->getPdo();
    echo "Laravel database connection successful!" . PHP_EOL;
} catch (Throwable $e) {
    echo "Laravel connection failed: " . $e->getMessage() . PHP_EOL;
}