<?php

namespace App\Services\SuperAdmin;

use App\Models\SuperAdminBackup;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Ifsnop\Mysqldump\Mysqldump;
use RuntimeException;
use Symfony\Component\Process\Process;
use Throwable;

class SuperAdminBackupService
{
    protected string $backupPath;
    protected string $sevenZip;
    protected string $password;

    public function __construct()
    {
        $this->backupPath = (string) config('backup.superadmin.path');
        $this->sevenZip = (string) config('backup.superadmin.seven_zip');
        $this->password = (string) config('backup.superadmin.zip_password');
    }

    /**
     * Create a full system backup directly.
     */
    public function createFullBackup(): SuperAdminBackup
    {
        $backup = SuperAdminBackup::create([
            'scope_type' => 'full',
            'scope_id' => null,
            'scope_label' => 'Full System Backup',
            'status' => 'processing',
            'created_by' => auth('superadmin')->id(),
            'created_by_name' => auth('superadmin')->user()?->name ?? 'Super Admin',
            'started_at' => now(),
        ]);

        $workingDirectory = null;
        $zipPath = null;

        try {
            @set_time_limit(0);

            $this->validateConfiguration();

            File::ensureDirectoryExists($this->backupPath);

            if (!is_writable($this->backupPath)) {
                throw new RuntimeException('Backup directory is not writable.');
            }

            $workingDirectory = storage_path(
                'framework/superadmin-backup-temp/' . $backup->id
            );

            File::ensureDirectoryExists($workingDirectory);

            $payloadDirectory = $workingDirectory .
                DIRECTORY_SEPARATOR . 'payload';

            File::ensureDirectoryExists($payloadDirectory);

            $sqlFile = $payloadDirectory .
                DIRECTORY_SEPARATOR . 'database.sql';

            $zipFileName = 'zap-paintpro-full-' .
                now()->format('Ymd_His') . '-' .
                $backup->id . '.zip';

            $zipPath = $this->backupPath .
                DIRECTORY_SEPARATOR . $zipFileName;

            $this->createDatabaseDump($sqlFile);

            $storageFileCount = $this->stageLocalStorage(
                $payloadDirectory
            );

            $this->createManifest(
                $payloadDirectory,
                $backup,
                $storageFileCount
            );

            $this->createEncryptedArchive(
                $zipPath,
                $payloadDirectory
            );

            $fileSize = filesize($zipPath);
            $checksum = hash_file('sha256', $zipPath);

            if (
                $fileSize === false ||
                $fileSize <= 0 ||
                $checksum === false
            ) {
                throw new RuntimeException('Backup archive validation failed.');
            }

            $backup->update([
                'file_name' => $zipFileName,
                'file_path' => $zipPath,
                'disk' => 'local',
                'file_size' => $fileSize,
                'checksum' => $checksum,
                'status' => 'completed',
                'metadata' => [
                    'scope' => 'full',
                    'database' => config('database.connections.mysql.database'),
                    'includes_database' => true,
                    'includes_local_storage' => true,
                    'storage_files_count' => $storageFileCount,
                    'encryption' => 'AES-256',
                    'archive_format' => 'ZIP',
                    'checksum_algorithm' => 'SHA-256',
                ],
                'error_message' => null,
                'completed_at' => now(),
            ]);

            return $backup->fresh();

        } catch (Throwable $e) {
            if ($zipPath && File::exists($zipPath)) {
                File::delete($zipPath);
            }

            Log::error('Super Admin backup failed.', [
                'backup_id' => $backup->id,
                'exception' => get_class($e),
                'error' => $e->getMessage(),
            ]);

            $backup->update([
                'status' => 'failed',
                'error_message' => 'Backup creation failed. Check application logs.',
                'completed_at' => now(),
            ]);

            throw $e;

        } finally {
            if ($workingDirectory && File::isDirectory($workingDirectory)) {
                File::deleteDirectory($workingDirectory);
            }
        }
    }

    /**
     * Create a shop-wise or branch-wise scoped backup.
     */
    public function createScopedBackup(
        string $scopeType,
        int $scopeId
    ): SuperAdminBackup {
        if (!in_array($scopeType, ['shop', 'branch'], true)) {
            throw new RuntimeException(
                'Only shop-wise and branch-wise backups are currently supported.'
            );
        }

        if ($scopeId <= 0) {
            throw new RuntimeException('Invalid backup scope ID.');
        }

        if ($scopeType === 'shop') {
            $scope = DB::table('shops')->where('id', $scopeId)->first();

            if (!$scope) {
                throw new RuntimeException('Selected shop was not found.');
            }

            $scopeLabel = $scope->shop_name ?? 'Shop #' . $scopeId;
        } else {
            $scope = DB::table('branches')->where('id', $scopeId)->first();

            if (!$scope) {
                throw new RuntimeException('Selected branch was not found.');
            }

            $scopeLabel = $scope->branch_name
                ?? $scope->name
                ?? 'Branch #' . $scopeId;
        }

        $backup = SuperAdminBackup::create([
            'scope_type' => $scopeType,
            'scope_id' => $scopeId,
            'scope_label' => $scopeLabel,
            'status' => 'processing',
            'created_by' => auth('superadmin')->id(),
            'created_by_name' => auth('superadmin')->user()?->name
                ?? 'Super Admin',
            'started_at' => now(),
        ]);

        $workingDirectory = null;
        $zipPath = null;

        try {
            @set_time_limit(0);

            $this->validateConfiguration();

            File::ensureDirectoryExists($this->backupPath);

            $workingDirectory = storage_path(
                'framework/superadmin-backup-temp/' . $backup->id
            );

            $payloadDirectory = $workingDirectory
                . DIRECTORY_SEPARATOR . 'payload';

            File::ensureDirectoryExists($payloadDirectory);

            $sqlFile = $payloadDirectory
                . DIRECTORY_SEPARATOR . 'database.sql';

            $zipFileName = 'zap-paintpro-' . $scopeType . '-'
                . $scopeId . '-' . now()->format('Ymd_His')
                . '-' . $backup->id . '.zip';

            $zipPath = $this->backupPath
                . DIRECTORY_SEPARATOR . $zipFileName;

            $this->createScopedDatabaseDump(
                $sqlFile,
                $scopeType,
                $scopeId
            );

            $storageFileCount = 0;

            $this->createScopedManifest(
                $payloadDirectory,
                $backup,
                $scopeType,
                $scopeId,
                $storageFileCount
            );

            $this->createEncryptedArchive(
                $zipPath,
                $payloadDirectory
            );

            $fileSize = filesize($zipPath);
            $checksum = hash_file('sha256', $zipPath);

            if (
                $fileSize === false ||
                $fileSize <= 0 ||
                $checksum === false
            ) {
                throw new RuntimeException(
                    'Scoped backup archive validation failed.'
                );
            }

            $backup->update([
                'file_name' => $zipFileName,
                'file_path' => $zipPath,
                'disk' => 'local',
                'file_size' => $fileSize,
                'checksum' => $checksum,
                'status' => 'completed',
                'metadata' => [
                    'scope' => $scopeType,
                    'scope_id' => $scopeId,
                    'scope_label' => $scopeLabel,
                    'database' => config('database.connections.mysql.database'),
                    'includes_database' => true,
                    'includes_local_storage' => false,
                    'storage_files_count' => $storageFileCount,
                    'encryption' => 'AES-256',
                    'archive_format' => 'ZIP',
                    'checksum_algorithm' => 'SHA-256',
                ],
                'error_message' => null,
                'completed_at' => now(),
            ]);

            return $backup->fresh();

        } catch (Throwable $e) {
            if ($zipPath && File::exists($zipPath)) {
                File::delete($zipPath);
            }

            Log::error('Super Admin scoped backup failed.', [
                'backup_id' => $backup->id,
                'scope_type' => $scopeType,
                'scope_id' => $scopeId,
                'exception' => get_class($e),
                'error' => $e->getMessage(),
            ]);

            $backup->update([
                'status' => 'failed',
                'error_message' =>
                    'Scoped backup creation failed. Check application logs.',
                'completed_at' => now(),
            ]);

            throw $e;

        } finally {
            if ($workingDirectory && File::isDirectory($workingDirectory)) {
                File::deleteDirectory($workingDirectory);
            }
        }
    }

    /**
     * Restore a completed Full System Backup.
     *
     * Creates an automatic safety backup before importing the selected backup.
     * Scoped backups are intentionally rejected.
     */
    public function restoreFullBackup(
        SuperAdminBackup $backup
    ): SuperAdminBackup {
        @set_time_limit(0);

        $this->validateConfiguration();

        if (
            $backup->scope_type !== 'full' ||
            $backup->status !== 'completed'
        ) {
            throw new RuntimeException(
                'Only completed Full System Backups can be restored.'
            );
        }

        $workingDirectory = storage_path(
            'framework/superadmin-restore-temp/' .
            $backup->id . '-' . now()->format('YmdHis')
        );

        $payloadDirectory = $workingDirectory .
            DIRECTORY_SEPARATOR . 'payload';

        File::ensureDirectoryExists($workingDirectory);

        $safetyBackup = null;

        try {
            // Validate the selected archive before creating the safety copy.
            $archivePath = $this->validateBackupArchive($backup);

            $this->verifyArchiveIntegrity($archivePath);

            $this->validateArchiveEntries($archivePath);

            File::ensureDirectoryExists($payloadDirectory);

            $this->extractBackupArchive(
                $archivePath,
                $payloadDirectory
            );

            $manifest = $this->validateExtractedBackup(
                $payloadDirectory,
                $backup
            );

            // Automatic safety backup must complete before live import.
            $safetyBackup = $this->createFullBackup();

            if (
                !$safetyBackup ||
                $safetyBackup->status !== 'completed' ||
                !$safetyBackup->file_path ||
                !File::exists($safetyBackup->file_path)
            ) {
                throw new RuntimeException(
                    'Automatic safety backup could not be verified.'
                );
            }

            $safetyMetadata = $safetyBackup->metadata ?? [];

            $safetyMetadata['backup_purpose'] =
                'Automatic safety backup before live restore';

            $safetyMetadata['restore_target_backup_id'] =
                $backup->id;

            $safetyBackup->update([
                'scope_label' =>
                    'Automatic Safety Backup before Restore #' . $backup->id,
                'metadata' => $safetyMetadata,
            ]);

            // Import database only after safety backup succeeds.
            $this->importDatabaseDump(
                $payloadDirectory . DIRECTORY_SEPARATOR . 'database.sql'
            );

            // Refresh Laravel's database connection after external MySQL import.
            DB::purge('mysql');
            DB::reconnect('mysql');

            // Restore files by merging; do not delete existing storage files.
            $storageDirectory = $payloadDirectory .
                DIRECTORY_SEPARATOR . 'storage';

            if (
                !empty($manifest['includes_local_storage']) &&
                File::isDirectory($storageDirectory)
            ) {
                $this->mergeRestoredStorage($storageDirectory);
            }

            Log::warning('Super Admin live database restore completed.', [
                'restored_backup_id' => $backup->id,
                'safety_backup_id' => $safetyBackup->id,
                'database' => config('database.connections.mysql.database'),
            ]);

            return $safetyBackup->fresh();

        } catch (Throwable $e) {
            Log::critical('Super Admin live restore operation failed.', [
                'backup_id' => $backup->id,
                'safety_backup_id' => $safetyBackup?->id,
                'exception' => get_class($e),
                'error' => $e->getMessage(),
            ]);

            throw $e;

        } finally {
            if (File::isDirectory($workingDirectory)) {
                File::deleteDirectory($workingDirectory);
            }
        }
    }

    /**
     * Validate backup archive location, file size and checksum.
     */
    protected function validateBackupArchive(
        SuperAdminBackup $backup
    ): string {
        $backupDirectory = realpath($this->backupPath);

        $realArchivePath = $backup->file_path
            ? realpath($backup->file_path)
            : false;

        if (
            !$backupDirectory ||
            !$realArchivePath ||
            !is_file($realArchivePath) ||
            realpath(dirname($realArchivePath)) !== $backupDirectory ||
            basename($realArchivePath) !== $backup->file_name
        ) {
            throw new RuntimeException(
                'Selected backup archive path is invalid.'
            );
        }

        $fileSize = filesize($realArchivePath);

        if ($fileSize === false || $fileSize <= 0) {
            throw new RuntimeException('Selected backup archive is empty.');
        }

        $maxSize = (int) config('backup.max_restore_size', 1073741824);

        if ($maxSize > 0 && $fileSize > $maxSize) {
            throw new RuntimeException(
                'Selected backup exceeds the configured maximum restore archive size.'
            );
        }

        if (empty($backup->checksum)) {
            throw new RuntimeException(
                'Backup checksum is missing. Restore has been blocked.'
            );
        }

        $actualChecksum = hash_file('sha256', $realArchivePath);

        if (
            !$actualChecksum ||
            !hash_equals(
                strtolower($backup->checksum),
                strtolower($actualChecksum)
            )
        ) {
            throw new RuntimeException(
                'Backup SHA-256 checksum verification failed.'
            );
        }

        return $realArchivePath;
    }

    /**
     * Verify encrypted ZIP archive integrity using 7-Zip.
     */
    protected function verifyArchiveIntegrity(string $archivePath): void
    {
        $process = new Process([
            $this->sevenZip,
            't',
            '-tzip',
            '-bd',
            '-y',
            '-p' . $this->password,
            $archivePath,
        ]);

        $process->setTimeout(3600);
        $process->run();

        if (!$process->isSuccessful()) {
            Log::error('Restore archive integrity test failed.', [
                'exit_code' => $process->getExitCode(),
                'error_output' => mb_substr($process->getErrorOutput(), 0, 3000),
                'console_output' => mb_substr($process->getOutput(), 0, 2000),
            ]);

            throw new RuntimeException(
                'Backup archive password or integrity verification failed.'
            );
        }
    }

    /**
     * Reject unsafe archive entry paths before extraction.
     */
    protected function validateArchiveEntries(string $archivePath): void
    {
        $process = new Process([
            $this->sevenZip,
            'l',
            '-slt',
            '-ba',
            '-p' . $this->password,
            $archivePath,
        ]);

        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException(
                'Could not inspect backup archive entries.'
            );
        }

        $lines = preg_split('/\r\n|\r|\n/', $process->getOutput());

        foreach ($lines as $line) {
            if (!str_starts_with($line, 'Path = ')) {
                continue;
            }

            $entry = trim(substr($line, 7));

            // Ignore the archive's own path if returned by 7-Zip.
            if ($entry === '' || $entry === $archivePath ||
                basename($entry) === basename($archivePath)) {
                continue;
            }

            $normalized = str_replace('\\', '/', $entry);

            if (
                str_starts_with($normalized, '/') ||
                preg_match('/^[A-Za-z]:/', $normalized) ||
                str_contains($normalized, "\0")
            ) {
                throw new RuntimeException(
                    'Backup archive contains an unsafe absolute path.'
                );
            }

            $segments = explode('/', $normalized);

            foreach ($segments as $segment) {
                if ($segment === '..') {
                    throw new RuntimeException(
                        'Backup archive contains a path traversal entry.'
                    );
                }
            }

            if (str_contains($normalized, ':')) {
                throw new RuntimeException(
                    'Backup archive contains an invalid path entry.'
                );
            }
        }
    }

    /**
     * Extract a validated encrypted archive into a fresh temporary directory.
     */
    protected function extractBackupArchive(
        string $archivePath,
        string $destination
    ): void {
        File::ensureDirectoryExists($destination);

        $process = new Process([
            $this->sevenZip,
            'x',
            '-tzip',
            '-bd',
            '-y',
            '-p' . $this->password,
            '-o' . $destination,
            $archivePath,
        ]);

        $process->setTimeout(7200);
        $process->run();

        if (!$process->isSuccessful()) {
            Log::error('Backup archive extraction failed.', [
                'exit_code' => $process->getExitCode(),
                'error_output' => mb_substr($process->getErrorOutput(), 0, 4000),
                'console_output' => mb_substr($process->getOutput(), 0, 2000),
            ]);

            throw new RuntimeException(
                'Backup archive extraction failed.'
            );
        }
    }

    /**
     * Validate manifest and required SQL file.
     */
    protected function validateExtractedBackup(
        string $payloadDirectory,
        SuperAdminBackup $backup
    ): array {
        $manifestPath = $payloadDirectory .
            DIRECTORY_SEPARATOR . 'backup_manifest.json';

        $sqlPath = $payloadDirectory .
            DIRECTORY_SEPARATOR . 'database.sql';

        if (!File::exists($manifestPath) || !File::exists($sqlPath)) {
            throw new RuntimeException(
                'Backup manifest or database SQL file is missing.'
            );
        }

        if (File::size($sqlPath) <= 0) {
            throw new RuntimeException(
                'Backup database SQL file is empty.'
            );
        }

        $manifestContent = File::get($manifestPath);

        $manifest = json_decode($manifestContent, true);

        if (!is_array($manifest)) {
            throw new RuntimeException(
                'Backup manifest is invalid.'
            );
        }

        $targetDatabase = (string) config(
            'database.connections.mysql.database'
        );

        if (
            ($manifest['application'] ?? null) !== 'ZapPaintPro' ||
            ($manifest['scope'] ?? null) !== 'full' ||
            (int) ($manifest['backup_id'] ?? 0) !== (int) $backup->id ||
            ($manifest['database'] ?? null) !== $targetDatabase
        ) {
            throw new RuntimeException(
                'Backup manifest does not match this application, backup record or target database.'
            );
        }

        return $manifest;
    }

    /**
     * Import SQL file into the currently configured MySQL database.
     *
     * SQL is streamed from disk; it is not loaded into PHP memory.
     */
   
/**
 * Import SQL file into the currently configured MySQL database.
 *
 * SQL is streamed from disk and is not loaded into PHP memory.
 * Existing Windows environment variables are preserved for the child process.
 */
protected function importDatabaseDump(string $sqlFile): void
{
    if (!File::exists($sqlFile) || File::size($sqlFile) <= 0) {
        throw new RuntimeException(
            'Database SQL file is missing or empty.'
        );
    }

    $mysqlBinary = (string) config('backup.mysql');

    if (
        $mysqlBinary === '' ||
        !File::exists($mysqlBinary) ||
        !is_file($mysqlBinary)
    ) {
        throw new RuntimeException(
            'Configured MySQL command-line executable was not found.'
        );
    }

    $connection = config('database.connections.mysql');

    foreach (['host', 'port', 'username', 'database'] as $key) {
        if (empty($connection[$key])) {
            throw new RuntimeException(
                'MySQL connection settings are incomplete.'
            );
        }
    }

    $arguments = [
        $mysqlBinary,
        '--protocol=TCP',
        '--host=' . $connection['host'],
        '--port=' . $connection['port'],
        '--user=' . $connection['username'],
        '--default-character-set=' . ($connection['charset'] ?? 'utf8mb4'),
        $connection['database'],
    ];

    // Preserve the complete Windows environment.
    $processEnvironment = getenv();

    if (!is_array($processEnvironment)) {
        $processEnvironment = [];
    }

    $databasePassword = (string) ($connection['password'] ?? '');

    if ($databasePassword !== '') {
        $processEnvironment['MYSQL_PWD'] = $databasePassword;
    }

    $process = new Process($arguments);

    $process->setTimeout(7200);
    $process->setEnv($processEnvironment);

    $stream = fopen($sqlFile, 'rb');

    if ($stream === false) {
        throw new RuntimeException(
            'Unable to open the database SQL file for import.'
        );
    }

    try {
        $process->setInput($stream);
        $process->run();

    } finally {
        if (is_resource($stream)) {
            fclose($stream);
        }
    }

    if (!$process->isSuccessful()) {
        Log::critical('MySQL live database import failed.', [
            'exit_code' => $process->getExitCode(),
            'error_output' => mb_substr(
                $process->getErrorOutput(),
                0,
                5000
            ),
            'console_output' => mb_substr(
                $process->getOutput(),
                0,
                3000
            ),
            'database' => $connection['database'],
            'host' => $connection['host'],
            'port' => $connection['port'],
        ]);

        throw new RuntimeException(
            'MySQL database import failed. Automatic safety backup has been retained.'
        );
    }
}

    /**
     * Merge restored storage files into the configured local disk.
     * Existing files not present in the archive are never deleted.
     */
    protected function mergeRestoredStorage(string $sourceDirectory): void
    {
        $destinationRoot = Storage::disk('local')->path('');

        File::ensureDirectoryExists($destinationRoot);

        $realSource = realpath($sourceDirectory);
        $realDestination = realpath($destinationRoot);

        if (!$realSource || !$realDestination) {
            throw new RuntimeException(
                'Storage restore source or destination is invalid.'
            );
        }

        $files = File::allFiles($realSource);

        foreach ($files as $file) {
            $sourcePath = $file->getPathname();

            if (is_link($sourcePath)) {
                throw new RuntimeException(
                    'Symbolic links are not allowed in restored storage.'
                );
            }

            $relativePath = substr(
                $sourcePath,
                strlen(rtrim($realSource, DIRECTORY_SEPARATOR)) + 1
            );

            $relativePath = str_replace('\\', '/', $relativePath);

            $this->validateStorageRelativePath($relativePath);

            $destinationPath = $realDestination .
                DIRECTORY_SEPARATOR .
                str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

            // Do not follow existing symbolic-link directories or files.
            $this->assertNoSymlinkInDestination(
                $realDestination,
                $destinationPath
            );

            File::ensureDirectoryExists(dirname($destinationPath));

            if (!File::copy($sourcePath, $destinationPath)) {
                throw new RuntimeException(
                    'A restored storage file could not be copied.'
                );
            }
        }
    }

    /**
     * Validate a relative storage file path.
     */
    protected function validateStorageRelativePath(string $relativePath): void
    {
        if (
            $relativePath === '' ||
            str_starts_with($relativePath, '/') ||
            preg_match('/^[A-Za-z]:/', $relativePath) ||
            str_contains($relativePath, "\0")
        ) {
            throw new RuntimeException(
                'Restored storage contains an invalid path.'
            );
        }

        foreach (explode('/', $relativePath) as $segment) {
            if ($segment === '' || $segment === '.' || $segment === '..') {
                throw new RuntimeException(
                    'Restored storage contains a path traversal entry.'
                );
            }
        }
    }

    /**
     * Prevent writing through symbolic links in the destination tree.
     */
    protected function assertNoSymlinkInDestination(
        string $destinationRoot,
        string $destinationPath
    ): void {
        $relative = substr(
            $destinationPath,
            strlen(rtrim($destinationRoot, DIRECTORY_SEPARATOR)) + 1
        );

        $current = $destinationRoot;

        $segments = explode(
            DIRECTORY_SEPARATOR,
            $relative
        );

        foreach ($segments as $segment) {
            $current .= DIRECTORY_SEPARATOR . $segment;

            if (is_link($current)) {
                throw new RuntimeException(
                    'A symbolic link exists in the storage restore destination.'
                );
            }
        }

        $normalizedRoot = realpath($destinationRoot);

        if (!$normalizedRoot) {
            throw new RuntimeException(
                'Storage destination root could not be resolved.'
            );
        }

        $normalizedParent = realpath(dirname($destinationPath));

        if (
            $normalizedParent &&
            $normalizedParent !== $normalizedRoot &&
            !str_starts_with(
                strtolower($normalizedParent),
                strtolower(rtrim($normalizedRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)
            )
        ) {
            throw new RuntimeException(
                'Storage restore destination escaped the configured storage directory.'
            );
        }
    }

    /**
     * Create a filtered database dump for one shop or branch.
     */
    protected function createScopedDatabaseDump(
        string $sqlFile,
        string $scopeType,
        int $scopeId
    ): void {
        $connection = config('database.connections.mysql');

        $database = $connection['database'];
        $host = $connection['host'];
        $port = $connection['port'];
        $username = $connection['username'];
        $password = $connection['password'] ?? '';
        $charset = $connection['charset'] ?? 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";

        $schema = DB::connection('mysql')->getSchemaBuilder();

        $tables = DB::connection('mysql')->select('SHOW TABLES');

        $tableNames = [];

        foreach ($tables as $table) {
            $values = array_values((array) $table);

            if (!empty($values[0])) {
                $tableNames[] = (string) $values[0];
            }
        }

        $excludedTables = [
            'super_admin_backups',
            'sessions',
            'database_backups',
            'cache',
            'cache_locks',
            'jobs',
            'job_batches',
            'failed_jobs',
            'migrations',
            'password_reset_tokens',
        ];

        $tableWheres = [];

        foreach ($tableNames as $tableName) {
            if (in_array($tableName, $excludedTables, true)) {
                continue;
            }

            $columns = $schema->getColumnListing($tableName);

            $tableWheres[$tableName] = '1 = 0';

            if ($scopeType === 'shop') {
                if ($tableName === 'shops') {
                    $tableWheres[$tableName] = '`id` = ' . $scopeId;
                } elseif (in_array('shop_id', $columns, true)) {
                    $tableWheres[$tableName] = '`shop_id` = ' . $scopeId;
                }
            }

            if ($scopeType === 'branch') {
                if ($tableName === 'branches') {
                    $tableWheres[$tableName] = '`id` = ' . $scopeId;
                } elseif (in_array('branch_id', $columns, true)) {
                    $tableWheres[$tableName] = '`branch_id` = ' . $scopeId;
                }
            }
        }

        if ($scopeType === 'branch') {
            $branch = DB::table('branches')
                ->where('id', $scopeId)
                ->first();

            if ($branch && isset($branch->shop_id)) {
                if (in_array('shops', $tableNames, true)) {
                    $tableWheres['shops'] =
                        '`id` = ' . (int) $branch->shop_id;
                }
            }
        }

        $childRelations = [
            'pos_bill_items' => [
                'parent' => 'pos_bills',
                'foreign_key' => 'pos_bill_id',
            ],
            'pos_payments' => [
                'parent' => 'pos_bills',
                'foreign_key' => 'pos_bill_id',
            ],
            'purchase_invoice_items' => [
                'parent' => 'purchase_invoices',
                'foreign_key' => 'purchase_invoice_id',
            ],
            'purchase_return_items' => [
                'parent' => 'purchase_returns',
                'foreign_key' => 'purchase_return_id',
            ],
            'quotation_items' => [
                'parent' => 'quotations',
                'foreign_key' => 'quotation_id',
            ],
            'stock_count_items' => [
                'parent' => 'stock_counts',
                'foreign_key' => 'stock_count_id',
            ],
            'supplier_payment_allocations' => [
                'parent' => 'supplier_payments',
                'foreign_key' => 'supplier_payment_id',
            ],
            'tinting_job_items' => [
                'parent' => 'tinting_jobs',
                'foreign_key' => 'tinting_job_id',
            ],
        ];

        foreach ($childRelations as $childTable => $relation) {
            if (
                !in_array($childTable, $tableNames, true) ||
                !in_array($relation['parent'], $tableNames, true)
            ) {
                continue;
            }

            $childColumns = $schema->getColumnListing($childTable);

            if (!in_array($relation['foreign_key'], $childColumns, true)) {
                continue;
            }

            $parentTable = $relation['parent'];
            $parentCondition = $tableWheres[$parentTable] ?? '1 = 0';

            if ($tableWheres[$childTable] === '1 = 0') {
                $tableWheres[$childTable] =
                    '`' . $relation['foreign_key'] . '` IN (
                        SELECT `id`
                        FROM `' . $parentTable . '`
                        WHERE ' . $parentCondition . '
                    )';
            }
        }

        File::ensureDirectoryExists(dirname($sqlFile));

        $dumpOptions = [
            'single-transaction' => true,
            'lock-tables' => false,
            'routines' => false,
            'events' => false,
            'skip-triggers' => true,
            'hex-blob' => true,
            'add-drop-table' => true,
            'default-character-set' => $charset,
            'exclude-tables' => array_values(array_intersect(
                $excludedTables,
                $tableNames
            )),
        ];

        try {
            $dump = new Mysqldump(
                $dsn,
                $username,
                $password,
                $dumpOptions
            );

            $dump->setTableWheres($tableWheres);
            $dump->start($sqlFile);

        } catch (Throwable $e) {
            Log::error('Scoped PHP MySQL dump failed.', [
                'scope_type' => $scopeType,
                'scope_id' => $scopeId,
                'exception' => get_class($e),
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException(
                'Scoped database dump failed.',
                0,
                $e
            );
        }

        if (!File::exists($sqlFile) || File::size($sqlFile) <= 0) {
            throw new RuntimeException(
                'Scoped database SQL file is empty.'
            );
        }
    }

    /**
     * Create manifest for a scoped backup.
     */
    protected function createScopedManifest(
        string $payloadDirectory,
        SuperAdminBackup $backup,
        string $scopeType,
        int $scopeId,
        int $storageFileCount
    ): void {
        $manifest = [
            'application' => 'ZapPaintPro',
            'backup_id' => $backup->id,
            'scope' => $scopeType,
            'scope_id' => $scopeId,
            'scope_label' => $backup->scope_label,
            'created_at' => now()->toIso8601String(),
            'database' => config('database.connections.mysql.database'),
            'storage_disk' => 'local',
            'storage_files_count' => $storageFileCount,
            'includes_local_storage' => false,
            'archive_format' => 'ZIP',
            'encryption' => 'AES-256',
            'checksum_algorithm' => 'SHA-256',
        ];

        $json = json_encode(
            $manifest,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
        );

        if ($json === false) {
            throw new RuntimeException(
                'Could not generate scoped backup manifest.'
            );
        }

        $manifestPath = $payloadDirectory .
            DIRECTORY_SEPARATOR . 'backup_manifest.json';

        if (File::put($manifestPath, $json) === false) {
            throw new RuntimeException(
                'Could not write scoped backup manifest.'
            );
        }
    }

    /**
     * Validate backup configuration.
     */
    protected function validateConfiguration(): void
    {
        if ($this->backupPath === '') {
            throw new RuntimeException(
                'Super Admin backup path is not configured.'
            );
        }

        if ($this->password === '') {
            throw new RuntimeException(
                'Super Admin backup password is not configured.'
            );
        }

        if (!File::exists($this->sevenZip) || !is_file($this->sevenZip)) {
            throw new RuntimeException(
                '7-Zip executable was not found.'
            );
        }

        $connection = config('database.connections.mysql');

        foreach (['host', 'port', 'username', 'database'] as $key) {
            if (empty($connection[$key])) {
                throw new RuntimeException(
                    'MySQL connection configuration is incomplete.'
                );
            }
        }

        DB::connection('mysql')->getPdo();

        File::ensureDirectoryExists($this->backupPath);

        if (!is_writable($this->backupPath)) {
            throw new RuntimeException(
                'Backup directory is not writable.'
            );
        }
    }

    /**
     * Create a complete MySQL database dump using PHP.
     */
    protected function createDatabaseDump(string $sqlFile): void
    {
        $connection = config('database.connections.mysql');

        File::ensureDirectoryExists(dirname($sqlFile));

        $database = $connection['database'];
        $host = $connection['host'];
        $port = $connection['port'];
        $username = $connection['username'];
        $password = $connection['password'] ?? '';
        $charset = $connection['charset'] ?? 'utf8mb4';

        $dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";

        $excludedTables = [
            'super_admin_backups',
            'sessions',
            'database_backups',
        ];

        $existingExcludedTables = [];

        foreach ($excludedTables as $table) {
            if (
                DB::connection('mysql')
                    ->getSchemaBuilder()
                    ->hasTable($table)
            ) {
                $existingExcludedTables[] = $table;
            }
        }

        $dumpOptions = [
            'single-transaction' => true,
            'lock-tables' => false,
            'routines' => true,
            'events' => true,
            'skip-triggers' => false,
            'add-drop-trigger' => true,
            'hex-blob' => true,
            'add-drop-table' => true,
            'default-character-set' => $charset,
            'exclude-tables' => $existingExcludedTables,
        ];

        try {
            $dump = new Mysqldump(
                $dsn,
                $username,
                $password,
                $dumpOptions
            );

            $dump->start($sqlFile);

        } catch (Throwable $e) {
            Log::error('Super Admin PHP MySQL dump failed.', [
                'exception' => get_class($e),
                'error' => $e->getMessage(),
                'database' => $database,
                'dump_file_exists' => File::exists($sqlFile),
                'dump_file_size' => File::exists($sqlFile)
                    ? File::size($sqlFile)
                    : 0,
            ]);

            throw new RuntimeException(
                'Database dump failed using PHP MySQL dump package.',
                0,
                $e
            );
        }

        if (!File::exists($sqlFile) || File::size($sqlFile) <= 0) {
            throw new RuntimeException(
                'Database SQL file was not generated or is empty.'
            );
        }
    }

    /**
     * Copy local uploaded files into backup staging.
     */
    protected function stageLocalStorage(string $payloadDirectory): int
    {
        $storageRoot = Storage::disk('local')->path('');

        if (!File::isDirectory($storageRoot)) {
            throw new RuntimeException(
                'Local storage directory was not found.'
            );
        }

        $destinationRoot = $payloadDirectory .
            DIRECTORY_SEPARATOR . 'storage';

        File::ensureDirectoryExists($destinationRoot);

        $excludedPaths = [
            storage_path('app/private/backups'),
            storage_path('app/private/superadmin-backups'),
            storage_path('app/private/superadmin-backup-temp'),
        ];

        $files = File::allFiles($storageRoot);

        $copiedCount = 0;

        foreach ($files as $file) {
            $absolutePath = $file->getPathname();

            if (is_link($absolutePath)) {
                continue;
            }

            if ($this->isExcludedPath($absolutePath, $excludedPaths)) {
                continue;
            }

            $relativePath = substr(
                $absolutePath,
                strlen(rtrim($storageRoot, DIRECTORY_SEPARATOR)) + 1
            );

            $relativePath = str_replace('\\', '/', $relativePath);

            $destinationPath = $destinationRoot .
                DIRECTORY_SEPARATOR .
                str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

            File::ensureDirectoryExists(dirname($destinationPath));

            if (!File::copy($absolutePath, $destinationPath)) {
                throw new RuntimeException(
                    'A local storage file could not be copied into backup staging.'
                );
            }

            $copiedCount++;
        }

        return $copiedCount;
    }

    /**
     * Check whether a path belongs to an excluded directory.
     */
    protected function isExcludedPath(
        string $path,
        array $excludedPaths
    ): bool {
        $normalizedPath = strtolower(
            str_replace('/', DIRECTORY_SEPARATOR, $path)
        );

        foreach ($excludedPaths as $excludedPath) {
            $normalizedExcluded = strtolower(
                rtrim(
                    str_replace('/', DIRECTORY_SEPARATOR, $excludedPath),
                    DIRECTORY_SEPARATOR
                )
            );

            if (
                $normalizedPath === $normalizedExcluded ||
                str_starts_with(
                    $normalizedPath,
                    $normalizedExcluded . DIRECTORY_SEPARATOR
                )
            ) {
                return true;
            }
        }

        return false;
    }

    /**
     * Create backup manifest.
     */
    protected function createManifest(
        string $payloadDirectory,
        SuperAdminBackup $backup,
        int $storageFileCount
    ): void {
        $manifest = [
            'application' => 'ZapPaintPro',
            'backup_id' => $backup->id,
            'scope' => 'full',
            'created_at' => now()->toIso8601String(),
            'database' => config('database.connections.mysql.database'),
            'storage_disk' => 'local',
            'storage_files_count' => $storageFileCount,
            'archive_format' => 'ZIP',
        ];

        $json = json_encode(
            $manifest,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
        );

        if ($json === false) {
            throw new RuntimeException(
                'Could not generate backup manifest.'
            );
        }

        $manifestPath = $payloadDirectory .
            DIRECTORY_SEPARATOR . 'backup_manifest.json';

        if (File::put($manifestPath, $json) === false) {
            throw new RuntimeException(
                'Could not write backup manifest.'
            );
        }
    }

    /**
     * Create AES-256 encrypted ZIP and verify its integrity.
     */
    protected function createEncryptedArchive(
        string $zipPath,
        string $payloadDirectory
    ): void {
        $databaseFile = $payloadDirectory .
            DIRECTORY_SEPARATOR . 'database.sql';

        $manifestFile = $payloadDirectory .
            DIRECTORY_SEPARATOR . 'backup_manifest.json';

        $storageDirectory = $payloadDirectory .
            DIRECTORY_SEPARATOR . 'storage';

        if (!File::exists($databaseFile) || File::size($databaseFile) <= 0) {
            throw new RuntimeException(
                'Database SQL file is missing or empty.'
            );
        }

        if (!File::exists($manifestFile)) {
            throw new RuntimeException(
                'Backup manifest file was not found.'
            );
        }

        $arguments = [
            $this->sevenZip,
            'a',
            '-tzip',
            '-mem=AES256',
            '-mx=5',
            '-bd',
            '-y',
            '-p' . $this->password,
            $zipPath,
            'database.sql',
        ];

        if (File::isDirectory($storageDirectory)) {
            $arguments[] = 'storage';
        }

        $arguments[] = 'backup_manifest.json';

        $process = new Process($arguments, $payloadDirectory);

        $process->setTimeout(3600);
        $process->run();

        if (!$process->isSuccessful()) {
            Log::error('Super Admin encrypted ZIP creation failed.', [
                'exit_code' => $process->getExitCode(),
                'error_output' => mb_substr($process->getErrorOutput(), 0, 4000),
                'console_output' => mb_substr($process->getOutput(), 0, 2000),
                'storage_directory_exists' => File::isDirectory($storageDirectory),
            ]);

            throw new RuntimeException(
                'Encrypted ZIP creation failed. Check Laravel logs.'
            );
        }

        if (!File::exists($zipPath) || File::size($zipPath) <= 0) {
            throw new RuntimeException(
                'Encrypted backup archive was not created.'
            );
        }

        $testArguments = [
            $this->sevenZip,
            't',
            '-tzip',
            '-bd',
            '-y',
            '-p' . $this->password,
            $zipPath,
        ];

        $testProcess = new Process($testArguments);

        $testProcess->setTimeout(3600);
        $testProcess->run();

        if (!$testProcess->isSuccessful()) {
            Log::error('Super Admin backup archive integrity test failed.', [
                'exit_code' => $testProcess->getExitCode(),
                'error_output' => mb_substr($testProcess->getErrorOutput(), 0, 4000),
                'console_output' => mb_substr($testProcess->getOutput(), 0, 2000),
            ]);

            throw new RuntimeException(
                'Backup archive integrity test failed.'
            );
        }
    }
}