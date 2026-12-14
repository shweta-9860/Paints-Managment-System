<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SuperAdminBackup;
use App\Models\Shop;
use App\Models\Branch;
use App\Services\SuperAdmin\SuperAdminBackupService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class BackupRestoreController extends Controller
{
    protected SuperAdminBackupService $backupService;

    public function __construct(SuperAdminBackupService $backupService)
    {
        $this->backupService = $backupService;
    }

    /**
     * Display the Super Admin backup dashboard.
     */
    public function index()
    {
        $backups = SuperAdminBackup::latest()->paginate(15);

        $totalBackups = SuperAdminBackup::count();

        $completedCount = SuperAdminBackup::where('status', 'completed')->count();

        $failedCount = SuperAdminBackup::where('status', 'failed')->count();

        $processingCount = SuperAdminBackup::where('status', 'processing')->count();

        $pendingCount = SuperAdminBackup::where('status', 'pending')->count();

        $shops = Shop::orderBy('shop_name')
            ->get(['id', 'shop_name']);

        $branches = Branch::orderBy('branch_name')
            ->get(['id', 'branch_name', 'shop_id']);

        $loggedInUser = auth('superadmin')->user();

        // Only completed Full System Backups can be restored.
        $restoreBackups = SuperAdminBackup::query()
            ->where('scope_type', 'full')
            ->where('status', 'completed')
            ->whereNotNull('file_path')
            ->whereNotNull('checksum')
            ->latest()
            ->get();

        return view('superadmin.backups.index', compact(
            'backups',
            'totalBackups',
            'completedCount',
            'failedCount',
            'processingCount',
            'pendingCount',
            'shops',
            'branches',
            'loggedInUser',
            'restoreBackups'
        ));
    }

    /**
     * Create Full, Shop-wise or Branch-wise Backup.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'scope_type' => 'required|in:full,shop,branch,user',
            'scope_id' => 'nullable|integer|min:1',
        ]);

        $scopeType = $validated['scope_type'];

        if ($scopeType === 'full') {
            $scopeId = null;
        } else {
            $scopeRequest = $request->validate([
                'scope_id' => 'required|integer|min:1',
            ]);

            $scopeId = (int) $scopeRequest['scope_id'];
        }

        if ($scopeType === 'user') {
            return redirect()
                ->route('superadmin.backups.index')
                ->with(
                    'error',
                    'User-wise Backup is temporarily unavailable until Business User data mapping is completed.'
                );
        }

        try {
            if ($scopeType === 'full') {
                $backup = $this->backupService->createFullBackup();
            } else {
                $backup = $this->backupService->createScopedBackup(
                    $scopeType,
                    $scopeId
                );
            }

            return redirect()
                ->route('superadmin.backups.index')
                ->with(
                    'success',
                    ucfirst($backup->scope_type) .
                    ' Backup created successfully. File: ' .
                    $backup->file_name
                );

        } catch (Throwable $e) {
            Log::error('Super Admin backup controller error.', [
                'scope_type' => $scopeType,
                'scope_id' => $scopeId,
                'exception' => get_class($e),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('superadmin.backups.index')
                ->with(
                    'error',
                    'Backup creation failed. Please check application logs.'
                );
        }
    }

    /**
     * Download a completed backup archive.
     */
    public function download(SuperAdminBackup $backup): BinaryFileResponse
    {
        abort_unless($backup->status === 'completed', 404);

        $path = $backup->file_path;

        abort_unless(
            $path && File::exists($path),
            404,
            'Backup file not found.'
        );

        $fileSize = filesize($path);

        abort_if(
            $fileSize === false || $fileSize <= 0,
            404,
            'Backup file is empty.'
        );

        while (ob_get_level() > 0) {
            ob_end_clean();
        }

        return response()->download(
            $path,
            $backup->file_name ?? basename($path),
            [
                'Content-Type' => 'application/zip',
                'Content-Length' => (string) $fileSize,
                'Content-Disposition' => 'attachment; filename="' .
                    addslashes($backup->file_name ?? basename($path)) . '"',
                'Content-Transfer-Encoding' => 'binary',
                'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
                'Pragma' => 'public',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Delete a backup archive and its history record.
     */
    public function destroy(SuperAdminBackup $backup)
    {
        try {
            if (in_array($backup->status, ['pending', 'processing'], true)) {
                return redirect()
                    ->route('superadmin.backups.index')
                    ->with(
                        'error',
                        'Pending or processing backups cannot be deleted.'
                    );
            }

            $backupDirectory = realpath(config('backup.superadmin.path'));

            if ($backup->file_path && File::exists($backup->file_path)) {
                $realFilePath = realpath($backup->file_path);

                $realFileDirectory = $realFilePath
                    ? realpath(dirname($realFilePath))
                    : false;

                if (
                    $realFilePath === false ||
                    $realFileDirectory === false ||
                    $backupDirectory === false ||
                    $realFileDirectory !== $backupDirectory ||
                    basename($realFilePath) !== $backup->file_name
                ) {
                    return redirect()
                        ->route('superadmin.backups.index')
                        ->with(
                            'error',
                            'Invalid backup file path. Backup was not deleted.'
                        );
                }

                if (!File::delete($realFilePath)) {
                    return redirect()
                        ->route('superadmin.backups.index')
                        ->with(
                            'error',
                            'Unable to delete the backup file.'
                        );
                }
            }

            $backup->delete();

            return redirect()
                ->route('superadmin.backups.index')
                ->with('success', 'Backup deleted successfully.');

        } catch (Throwable $e) {
            Log::error('Super Admin backup deletion failed.', [
                'backup_id' => $backup->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('superadmin.backups.index')
                ->with('error', 'Unable to delete backup.');
        }
    }

    /**
     * Restore a completed Full System Backup to the live database.
     */
    public function restore(Request $request)
    {
        $validated = $request->validate([
            'backup_id' => [
                'required',
                'integer',
                'min:1',
                'exists:super_admin_backups,id',
            ],
            'restore_confirmation' => [
                'required',
                'in:RESTORE LIVE DATABASE',
            ],
            'restore_acknowledgement' => [
                'required',
                'accepted',
            ],
        ], [
            'backup_id.required' => 'Please select a Full System Backup.',
            'restore_confirmation.in' => 'Please enter the exact restore confirmation text.',
            'restore_acknowledgement.accepted' => 'You must acknowledge the live database overwrite.',
        ]);

        $backup = SuperAdminBackup::findOrFail($validated['backup_id']);

        if (
            $backup->scope_type !== 'full' ||
            $backup->status !== 'completed'
        ) {
            return redirect()
                ->route('superadmin.backups.index')
                ->with(
                    'error',
                    'Only completed Full System Backups can be restored.'
                );
        }

        try {
            @set_time_limit(0);

            $safetyBackup = $this->backupService->restoreFullBackup($backup);

            return redirect()
                ->route('superadmin.backups.index')
                ->with(
                    'success',
                    'System restore completed. Automatic safety backup #' .
                    $safetyBackup->id .
                    ' was created before restoration.'
                );

        } catch (Throwable $e) {
            Log::error('Super Admin live restore failed.', [
                'backup_id' => $backup->id,
                'exception' => get_class($e),
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('superadmin.backups.index')
                ->with(
                    'error',
                    'Restore could not be completed. The automatic safety backup, if created, has been retained. Check application logs before retrying.'
                );
        }
    }
}