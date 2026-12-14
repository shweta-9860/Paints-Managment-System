<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    /**
     * Log newly created records.
     */
    public function created(Model $model): void
    {
        $this->record(
            $model,
            'created',
            [],
            $model->getAttributes()
        );
    }

    /**
     * Log updated records.
     */
    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        $previous = $model->getPrevious();

        $oldValues = [];
        $newValues = [];

        foreach ($changes as $key => $newValue) {
            if (in_array($key, [
                'updated_at',
                'created_at',
            ], true)) {
                continue;
            }

            $oldValues[$key] = $previous[$key] ?? null;
            $newValues[$key] = $newValue;
        }

        if (empty($newValues)) {
            return;
        }

        $this->record(
            $model,
            'updated',
            $oldValues,
            $newValues
        );
    }

    /**
     * Log deleted records.
     */
    public function deleted(Model $model): void
    {
        $this->record(
            $model,
            'deleted',
            $model->getAttributes(),
            []
        );
    }

    /**
     * Save audit entry.
     */
    protected function record(
        Model $model,
        string $action,
        array $oldValues,
        array $newValues
    ): void {
        if ($model instanceof AuditLog) {
            return;
        }

        $module = $this->resolveModule($model);

        app(AuditLogger::class)->log(
            module: $module,
            action: $action,
            description: class_basename($model) . ' ' . $action,
            oldValues: $oldValues,
            newValues: $newValues,
            model: $model
        );
    }

    /**
     * Resolve module name from model class.
     */
    protected function resolveModule(Model $model): string
    {
        return str(class_basename($model))
            ->snake()
            ->replace('_', ' ')
            ->title()
            ->toString();
    }
}
