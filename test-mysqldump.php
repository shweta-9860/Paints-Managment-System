<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$db = config('database.connections.mysql');

$dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['database']};charset=utf8mb4";

$directory = storage_path('app/private/backups');

if (!is_dir($directory)) {
    mkdir($directory, 0755, true);
}

$path = $directory . '/php_dump_test.sql';

$dump = new \Ifsnop\Mysqldump\Mysqldump(
    $dsn,
    $db['username'],
    $db['password'] ?? '',
    [
        'single-transaction' => true,
        'routines' => true,
        'events' => true,
        'hex-blob' => true,
    ]
);

$dump->start($path);

echo "DUMP_SUCCESS: " . filesize($path) . PHP_EOL;
