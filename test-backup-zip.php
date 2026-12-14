<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\DatabaseBackup;
use Illuminate\Support\Facades\Crypt;

$backup = DatabaseBackup::latest()->first();

if (!$backup || !is_file($backup->file_path)) {
    exit("ERROR: Backup file not found\n");
}

echo "BACKUP: " . $backup->file_name . PHP_EOL;
echo "FILE SIZE: " . filesize($backup->file_path) . PHP_EOL;

$zip = new ZipArchive();

$result = $zip->open($backup->file_path);

if ($result !== true) {
    exit("ZIP_OPEN_FAILED: " . $result . PHP_EOL);
}

echo "ZIP_OPEN: SUCCESS" . PHP_EOL;

$index = $zip->locateName('database.sql');

if ($index === false) {
    $zip->close();
    exit("SQL_ENTRY: NOT FOUND" . PHP_EOL);
}

echo "SQL_ENTRY: FOUND" . PHP_EOL;

$password = Crypt::decryptString($backup->encrypted_password);
$zip->setPassword($password);

$stream = $zip->getStream('database.sql');

if ($stream === false) {
    $zip->close();
    exit("PASSWORD_READ: FAILED" . PHP_EOL);
}

$data = stream_get_contents($stream);
fclose($stream);
$zip->close();

if ($data === false || strlen($data) === 0) {
    exit("SQL_READ: FAILED" . PHP_EOL);
}

echo "PASSWORD_READ: SUCCESS" . PHP_EOL;
echo "SQL_SIZE: " . strlen($data) . PHP_EOL;
echo "SQL_HEADER: " . substr($data, 0, 30) . PHP_EOL;
echo "ZIP_TEST: SUCCESS" . PHP_EOL;
echo "SERVER_SHA256: " . hash_file("sha256", $backup->file_path) . PHP_EOL;
echo "SERVER_PATH: " . $backup->file_path . PHP_EOL;
