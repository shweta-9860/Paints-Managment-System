<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Str;
use Throwable;

class AuditLogger
{
    protected array $excludedFields = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'api_token',
        'access_token',
        'refresh_token',
        'secret',
    ];

    public function log(
        string $module,
        string $action,
        string $description,
        array $oldValues = [],
        array $newValues = [],
        ?Model $model = null
    ): ?AuditLog {
        try {
            $user = Auth::user();

            // Prefer the actual record's shop and branch.
            $shopId = $model?->getAttribute('shop_id')
                ?? $user?->shop_id
                ?? session('shop_id');

            $branchId = $model?->getAttribute('branch_id')
                ?? ($user?->role === 'branch_admin'
                    ? $user->branch_id
                    : session('branch_id'));

            if (!$shopId) {
                throw new \RuntimeException(
                    'Audit log requires a shop context.'
                );
            }

            if ($branchId !== null) {
                $validBranch = Branch::withoutGlobalScopes()
                    ->where('id', $branchId)
                    ->where('shop_id', $shopId)
                    ->exists();

                if (!$validBranch) {
                    throw new \RuntimeException(
                        'Invalid branch context for audit log.'
                    );
                }
            }

            return AuditLog::create([
                'shop_id' => $shopId,
                'branch_id' => $branchId,

                'user_id' => $user?->id,
                'user_name' => $user?->name ?? 'System',

                'module' => Str::limit($module, 100, ''),
                'action' => Str::limit($action, 50, ''),

                'auditable_type' => $model
                    ? get_class($model)
                    : null,

                'auditable_id' => $model?->getKey(),

                'description' => $description,

                'old_values' => $this->sanitize($oldValues) ?: null,
                'new_values' => $this->sanitize($newValues) ?: null,

                'ip_address' => Request::ip(),
                'user_agent' => Request::userAgent(),

                'created_at' => now(),
            ]);
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }

    public function logModelChange(
        Model $model,
        string $module,
        string $action,
        string $description
    ): ?AuditLog {
        return $this->log(
            module: $module,
            action: $action,
            description: $description,
            oldValues: $action === 'created'
                ? []
                : $model->getRawOriginal(),
            newValues: $action === 'deleted'
                ? []
                : $model->getAttributes(),
            model: $model
        );
    }

    protected function sanitize(array $values): array
    {
        $clean = [];

        foreach ($values as $key => $value) {
            if (in_array(
                strtolower((string) $key),
                $this->excludedFields,
                true
            )) {
                continue;
            }

            if (is_array($value)) {
                $value = $this->sanitize($value);
            }

            $clean[$key] = $value;
        }

        return $clean;
    }
}
