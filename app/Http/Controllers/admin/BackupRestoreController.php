<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\DatabaseBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\Process\Process;
use ZipArchive;
use RuntimeException;
use Throwable;

class BackupRestoreController extends Controller
{
    /**
     * Get backup directory.
     */
    private function backupDirectory(): string
    {
        $directory = storage_path('app/private/backups');

        if (!is_dir($directory)) {
            if (!mkdir($directory, 0755, true) && !is_dir($directory)) {
                throw new RuntimeException(
                    'Unable to create backup directory.'
                );
            }
        }

        return $directory;
    }

    /**
     * Create database SQL backup and encrypt it inside ZIP.
     */
    private function createBackupFile(
        string $password,
        string $originalName
    ): DatabaseBackup {
        $directory = $this->backupDirectory();

        $fileName = 'zap_paintpro_' .
            date('Ymd_His') . '_' .
            Str::random(6) . '.zip';

        $zipPath = $directory . DIRECTORY_SEPARATOR . $fileName;
        $sqlPath = $directory . DIRECTORY_SEPARATOR . Str::uuid() . '.sql';

        $db = config('database.connections.mysql');

        $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['database']};charset=utf8mb4";

        try {
            // Generate SQL database dump.
            $dump = new \Ifsnop\Mysqldump\Mysqldump(
                $dsn,
                $db['username'],
                $db['password'] ?? '',
                [
                    'single-transaction' => true,
                    'routines' => true,
                    'events' => true,
                    'hex-blob' => true,
                    'add-drop-table' => true,
                    'default-character-set' => 'utf8mb4',
                ]
            );

            $dump->start($sqlPath);

            if (!is_file($sqlPath) || filesize($sqlPath) === 0) {
                throw new RuntimeException(
                    'SQL database export failed.'
                );
            }

            // Create ZIP archive.
            $zip = new ZipArchive();

            $openResult = $zip->open(
                $zipPath,
                ZipArchive::CREATE | ZipArchive::OVERWRITE
            );

            if ($openResult !== true) {
                throw new RuntimeException(
                    'Unable to create ZIP file.'
                );
            }

            // Add SQL file with a visible filename.
            if (!$zip->addFile($sqlPath, 'database.sql')) {
                $zip->close();

                throw new RuntimeException(
                    'Unable to add SQL file to ZIP.'
                );
            }

            // Encrypt SQL file using AES-256.
            if (!$zip->setEncryptionName(
                'database.sql',
                ZipArchive::EM_AES_256,
                $password
            )) {
                $zip->close();

                throw new RuntimeException(
                    'AES-256 ZIP encryption failed.'
                );
            }

            if (!$zip->close()) {
                throw new RuntimeException(
                    'Unable to finalize ZIP archive.'
                );
            }

            if (!is_file($zipPath) || filesize($zipPath) === 0) {
                throw new RuntimeException(
                    'ZIP backup file is empty.'
                );
            }

            // Verify ZIP header and archive structure.
            $handle = fopen($zipPath, 'rb');

            if ($handle === false) {
                throw new RuntimeException(
                    'Unable to verify ZIP archive.'
                );
            }

            $header = fread($handle, 4);
            fclose($handle);

            if ($header !== "PK\x03\x04") {
                throw new RuntimeException(
                    'Generated ZIP file has an invalid header.'
                );
            }

            $verifyZip = new ZipArchive();

            if ($verifyZip->open($zipPath) !== true) {
                throw new RuntimeException(
                    'Generated ZIP archive verification failed.'
                );
            }

            $sqlIndex = $verifyZip->locateName('database.sql');

            $verifyZip->close();

            if ($sqlIndex === false) {
                throw new RuntimeException(
                    'database.sql is missing from ZIP archive.'
                );
            }

            return DatabaseBackup::create([
                'file_name' => $fileName,
                'file_path' => $zipPath,
                'original_name' => $originalName,
                'file_size' => filesize($zipPath),
                'encrypted_password' => Crypt::encryptString($password),
                'status' => 'completed',
            ]);

        } catch (Throwable $e) {
            if (is_file($zipPath)) {
                @unlink($zipPath);
            }

            Log::error('Backup creation failed', [
                'error' => $e->getMessage(),
            ]);

            throw $e;

        } finally {
            if (is_file($sqlPath)) {
                @unlink($sqlPath);
            }
        }
    }

    /**
     * Display backup history.
     */
    public function index()
    {
        $backups = DatabaseBackup::latest()->get();

        return view('backups.index', compact('backups'));
    }

    /**
     * Create database backup using common configured password.
     */
    public function store(Request $request)
    {
        try {
            $password = config('backup.zip_password');

            if (empty($password)) {
                throw new RuntimeException(
                    'Backup ZIP password is not configured.'
                );
            }

            $this->createBackupFile(
                $password,
                'ZapPaintPro Database Backup'
            );

            return redirect()
                ->route('backups.index')
                ->with(
                    'success',
                    'Database backup created successfully. Use your configured common password to extract the ZIP.'
                );

        } catch (Throwable $e) {
            Log::error('Backup request failed', [
                'error' => $e->getMessage(),
            ]);

            return back()->withErrors([
                'backup' => 'Backup failed. Please check the Laravel log.',
            ]);
        }
    }

    /**
     * Download encrypted ZIP backup without modifying binary content.
     */
    public function download(string $filename)
    {
        $backup = DatabaseBackup::where('file_name', $filename)
            ->where('status', 'completed')
            ->firstOrFail();

        abort_unless(
            is_file($backup->file_path),
            404,
            'Backup file not found.'
        );

        $filePath = $backup->file_path;
        $fileName = $backup->file_name;

        $fileSize = filesize($filePath);

        abort_if(
            $fileSize === false || $fileSize === 0,
            404,
            'Backup file is empty.'
        );

        return response()->streamDownload(
            function () use ($filePath) {

                // Clear all active output buffers.
                // This prevents unwanted bytes before ZIP header.
                while (ob_get_level() > 0) {
                    ob_end_clean();
                }

                $handle = fopen($filePath, 'rb');

                if ($handle === false) {
                    throw new RuntimeException(
                        'Unable to open backup file for download.'
                    );
                }

                try {
                    fpassthru($handle);
                } finally {
                    fclose($handle);
                }
            },
            $fileName,
            [
                'Content-Type' => 'application/zip',
                'Content-Length' => (string) $fileSize,
                'Content-Transfer-Encoding' => 'binary',
                'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
                'Pragma' => 'public',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

/**
 * Restore database from selected encrypted ZIP backup.
 */
public function restore(Request $request)
{
    $request->validate([
        'backup_id' => [
            'required',
            'integer',
            'exists:database_backups,id',
        ],
        'confirm_restore' => ['required', 'accepted'],
    ]);

    $backup = DatabaseBackup::where('id', $request->backup_id)
        ->where('status', 'completed')
        ->firstOrFail();

    abort_unless(
        is_file($backup->file_path),
        404,
        'Backup ZIP file not found.'
    );

    $directory = $this->backupDirectory();

    $sqlPath = $directory . DIRECTORY_SEPARATOR .
        Str::uuid() . '_restore.sql';

    $zip = new ZipArchive();

    $zipOpened = false;
    $stream = null;
    $output = null;
    $input = null;

    try {

        /*
         * STEP 1:
         * Decrypt the password saved for this backup.
         * This supports older backups with their original passwords.
         */
        if (empty($backup->encrypted_password)) {
            throw new RuntimeException(
                'Backup password information is missing.'
            );
        }

        $password = Crypt::decryptString(
            $backup->encrypted_password
        );

        /*
         * STEP 2:
         * Open ZIP and verify database.sql exists.
         */
        if ($zip->open($backup->file_path) !== true) {
            throw new RuntimeException(
                'Invalid or corrupted backup ZIP file.'
            );
        }

        $zipOpened = true;

        if (!$zip->setPassword($password)) {
            throw new RuntimeException(
                'Unable to configure ZIP password.'
            );
        }

        $sqlIndex = $zip->locateName('database.sql');

        if ($sqlIndex === false) {
            throw new RuntimeException(
                'database.sql not found inside backup ZIP.'
            );
        }

        /*
         * STEP 3:
         * Extract encrypted SQL into a temporary file.
         */
        $stream = $zip->getStream('database.sql');

        if ($stream === false) {
            throw new RuntimeException(
                'Unable to decrypt SQL file. Password may be incorrect or backup may be damaged.'
            );
        }

        $output = fopen($sqlPath, 'wb');

        if ($output === false) {
            throw new RuntimeException(
                'Unable to create temporary SQL file.'
            );
        }

        while (!feof($stream)) {

            $chunk = fread($stream, 8192);

            if ($chunk === false) {
                throw new RuntimeException(
                    'Error reading encrypted SQL file.'
                );
            }

            if ($chunk !== '') {

                $written = fwrite($output, $chunk);

                if (
                    $written === false ||
                    $written !== strlen($chunk)
                ) {
                    throw new RuntimeException(
                        'Error writing temporary SQL file.'
                    );
                }
            }
        }

        fclose($stream);
        $stream = null;

        if (!fclose($output)) {
            $output = null;

            throw new RuntimeException(
                'Unable to finalize temporary SQL file.'
            );
        }

        $output = null;

        if (!$zip->close()) {
            $zipOpened = false;

            throw new RuntimeException(
                'Unable to close backup ZIP file.'
            );
        }

        $zipOpened = false;

        if (!is_file($sqlPath) || filesize($sqlPath) === 0) {
            throw new RuntimeException(
                'SQL extraction failed or generated an empty file.'
            );
        }

        /*
         * STEP 4:
         * Create a safety backup before restoring.
         * New safety backup uses the configured common password.
         */
        $safetyPassword = config('backup.zip_password');

        if (empty($safetyPassword)) {
            throw new RuntimeException(
                'Common backup password is not configured. Restore cancelled.'
            );
        }

        $safetyBackup = $this->createBackupFile(
            $safetyPassword,
            'Automatic Safety Backup Before Restore'
        );

        $safetyBackupData = [
            'file_name' => $safetyBackup->file_name,
            'file_path' => $safetyBackup->file_path,
            'original_name' => $safetyBackup->original_name,
            'file_size' => $safetyBackup->file_size,
            'encrypted_password' => $safetyBackup->encrypted_password,
            'status' => 'completed',
        ];

        /*
         * STEP 5:
         * Validate MySQL executable and database configuration.
         */
        $db = config('database.connections.mysql');

        $mysqlPath = config(
            'backup.mysql',
            'C:/xampp/mysql/bin/mysql.exe'
        );

        if (!is_file($mysqlPath)) {
            throw new RuntimeException(
                'MySQL executable not found: ' . $mysqlPath
            );
        }

        if (empty($db['database']) || empty($db['username'])) {
            throw new RuntimeException(
                'Database configuration is incomplete.'
            );
        }

        /*
         * STEP 6:
         * Restore SQL using MySQL command-line executable.
         */
        $mysqlCommand = [
            $mysqlPath,
            '--protocol=TCP',
            '--host=' . $db['host'],
            '--port=' . $db['port'],
            '--user=' . $db['username'],
            '--default-character-set=utf8mb4',
            $db['database'],
        ];

        $input = fopen($sqlPath, 'rb');

        if ($input === false) {
            throw new RuntimeException(
                'Unable to open extracted SQL file.'
            );
        }

        $process = new Process(
            $mysqlCommand,
            base_path(),
            [
                'MYSQL_PWD' => (string) ($db['password'] ?? ''),
            ]
        );

        $process->setInput($input);
        $process->setTimeout(null);
        $process->run();

        fclose($input);
        $input = null;

        if (!$process->isSuccessful()) {
            throw new RuntimeException(
                'Database restore failed: ' .
                $process->getErrorOutput()
            );
        }

        /*
         * STEP 7:
         * Re-create safety backup history after restoration.
         * Restore may have replaced the database_backups table.
         */
        DatabaseBackup::create($safetyBackupData);

        Log::info('Database restored successfully.', [
            'backup_id' => $backup->id,
            'backup_file' => $backup->file_name,
        ]);

        return redirect()
            ->route('backups.index')
            ->with(
                'success',
                'Database restored successfully. Automatic safety backup was created.'
            );

    } catch (Throwable $e) {

        Log::error('Database restore failed', [
            'backup_id' => $backup->id,
            'backup_file' => $backup->file_name,
            'error' => $e->getMessage(),
        ]);

        return back()->withErrors([
            'restore' => 'Restore failed: ' . $e->getMessage(),
        ]);

    } finally {

        if (is_resource($stream)) {
            fclose($stream);
        }

        if (is_resource($output)) {
            fclose($output);
        }

        if (is_resource($input)) {
            fclose($input);
        }

        if ($zipOpened) {
            $zip->close();
        }

        if (is_file($sqlPath)) {
            @unlink($sqlPath);
        }
    }
}
public function destroy(DatabaseBackup $backup)
{
    try {
        $backupDirectory = realpath($this->backupDirectory());

        $filePath = $backup->file_path;

        // Fallback: use the configured backup directory and filename.
        if (empty($filePath)) {
            $filePath = $this->backupDirectory()
                . DIRECTORY_SEPARATOR
                . $backup->file_name;
        }

        $realFilePath = realpath($filePath);

        // Delete the physical file only if it belongs to the backup directory.
        if ($realFilePath !== false && is_file($realFilePath)) {

            $realFileDirectory = realpath(dirname($realFilePath));

            if (
                $backupDirectory === false ||
                $realFileDirectory !== $backupDirectory ||
                basename($realFilePath) !== $backup->file_name
            ) {
                return redirect()
                    ->route('backups.index')
                    ->with('error', 'Invalid backup file path. Backup was not deleted.');
            }

            if (!unlink($realFilePath)) {
                return redirect()
                    ->route('backups.index')
                    ->with('error', 'Unable to delete the backup file.');
            }
        }

        // Delete the database record after the file is deleted.
        $backup->delete();

        return redirect()
            ->route('backups.index')
            ->with('success', 'Backup deleted successfully.');

    } catch (\Throwable $e) {

        \Log::error('Backup deletion failed', [
            'backup_id' => $backup->id,
            'error' => $e->getMessage(),
        ]);

        return redirect()
            ->route('backups.index')
            ->with('error', 'Something went wrong while deleting the backup.');
    }
}
}
