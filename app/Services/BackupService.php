<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Symfony\Component\Process\Process;
use Throwable;

class BackupService
{
    public function createDatabaseBackup(): array
    {
        $backupPath = config('backup.path');
        $dumpTool = config('backup.mysqldump');
        $zipTool = config('backup.seven_zip');
        $password = (string) config('backup.zip_password');

        $db = config('database.connections.mysql');

        if (!$password) {
            throw new RuntimeException('Backup password is not configured.');
        }

        if (!is_file($dumpTool) || !is_file($zipTool)) {
            throw new RuntimeException('Backup tools are not available.');
        }

        if (($db['driver'] ?? '') !== 'mysql') {
            throw new RuntimeException('Only MySQL database backups are supported.');
        }

        if (empty($db['database']) || empty($db['username'])) {
            throw new RuntimeException('Database configuration is incomplete.');
        }

        if (
            !is_dir($backupPath) &&
            !mkdir($backupPath, 0750, true) &&
            !is_dir($backupPath)
        ) {
            throw new RuntimeException('Unable to create backup directory.');
        }

        $filename = 'ZapPaintPro_DB_' . now()->format('Ymd_His') . '.zip';

        $sqlPath = $backupPath . DIRECTORY_SEPARATOR
            . '.database_' . Str::uuid() . '.sql';

        $partialZip = $backupPath . DIRECTORY_SEPARATOR
            . '.' . Str::uuid() . '.partial.zip';

        $finalZip = $backupPath . DIRECTORY_SEPARATOR . $filename;

        try {

            // Create MySQL database dump.
            $dumpCommand = [
                $dumpTool,
                '--single-transaction',
                '--routines',
                '--triggers',
                '--events',
                '--hex-blob',
                '--default-character-set=utf8mb4',
                '--protocol=TCP',
                '--host=127.0.0.1',
                '--port=' . ($db['port'] ?? 3306),
                '--user=' . $db['username'],
                '--result-file=' . $sqlPath,
                $db['database'],
            ];

            $dumpProcess = new Process(
                $dumpCommand,
                base_path(),
                [
                    'MYSQL_PWD' => (string) ($db['password'] ?? ''),
                ]
            );

            $dumpProcess->setTimeout(3600);
            $dumpProcess->run();

            if (
                !$dumpProcess->isSuccessful() ||
                !is_file($sqlPath) ||
                filesize($sqlPath) === 0
            ) {
                $dumpError = $dumpProcess->getErrorOutput();
                $dumpOutput = $dumpProcess->getOutput();

                $secrets = array_filter([
                    (string) ($db['password'] ?? ''),
                    $password,
                ]);

                $dumpError = str_replace(
                    $secrets,
                    '[REDACTED]',
                    $dumpError
                );

                $dumpOutput = str_replace(
                    $secrets,
                    '[REDACTED]',
                    $dumpOutput
                );

                Log::error('MySQL database dump diagnostic.', [
                    'exit_code' => $dumpProcess->getExitCode(),
                    'error' => $dumpError,
                    'output' => $dumpOutput,
                    'sql_file_exists' => is_file($sqlPath),
                    'sql_file_size' => is_file($sqlPath)
                        ? filesize($sqlPath)
                        : 0,
                ]);

                throw new RuntimeException('Database dump failed.');
            }

            // Create AES-256 encrypted ZIP.
            $zipCommand = [
                $zipTool,
                'a',
                '-tzip',
                '-mem=AES256',
                '-p' . $password,
                '-y',
                $partialZip,
                $sqlPath,
            ];

            $zipProcess = new Process($zipCommand, base_path());
            $zipProcess->setTimeout(3600);
            $zipProcess->run();

            if (
                !$zipProcess->isSuccessful() ||
                !is_file($partialZip) ||
                filesize($partialZip) === 0
            ) {
                throw new RuntimeException('Encrypted ZIP creation failed.');
            }

            // Verify encrypted archive using configured password.
            $verifyCommand = [
                $zipTool,
                't',
                '-p' . $password,
                $partialZip,
            ];

            $verifyProcess = new Process($verifyCommand, base_path());
            $verifyProcess->setTimeout(3600);
            $verifyProcess->run();

            if (!$verifyProcess->isSuccessful()) {
                throw new RuntimeException('Backup password verification failed.');
            }

            // Finalize backup file.
            if (!rename($partialZip, $finalZip)) {
                throw new RuntimeException('Unable to finalize backup file.');
            }

            return [
                'filename' => $filename,
                'path' => $finalZip,
                'size' => filesize($finalZip),
                'database' => $db['database'],
                'created_at' => now()->toDateTimeString(),
                'encryption' => 'AES-256',
                'verified' => true,
            ];

        } catch (Throwable $exception) {

            if (is_file($finalZip)) {
                @unlink($finalZip);
            }

            // Log original error without exposing ZIP password.
            $errorMessage = str_replace(
                $password,
                '[REDACTED]',
                $exception->getMessage()
            );

            Log::error('BackupService original failure.', [
                'exception' => get_class($exception),
                'message' => $errorMessage,
                'previous_exception' => $exception->getPrevious()
                    ? get_class($exception->getPrevious())
                    : null,
            ]);

            throw new RuntimeException(
                'Backup could not be completed. Check Laravel logs and backup configuration.',
                0,
                $exception
            );

        } finally {

            // Always remove temporary files.
            if (is_file($sqlPath)) {
                @unlink($sqlPath);
            }

            if (is_file($partialZip)) {
                @unlink($partialZip);
            }
        }
    }
}
