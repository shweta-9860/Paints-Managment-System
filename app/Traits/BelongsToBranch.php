<?php

namespace App\Traits;

use App\Models\Branch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

trait BelongsToBranch
{
    protected static function bootBelongsToBranch(): void
    {
        static::addGlobalScope('branch_isolation', function (Builder $query) {
            $user = Auth::user();

            if (!$user) {
                return;
            }

            $shopId = $user->shop_id ?? session('shop_id');

            if (!$shopId) {
                $query->whereRaw('1 = 0');
                return;
            }

            $query->where(
                $query->getModel()->qualifyColumn('shop_id'),
                $shopId
            );

            if (in_array($user->role, ['branch_admin', 'branch_user'], true)) {
                if (!$user->branch_id) {
                    $query->whereRaw('1 = 0');
                    return;
                }

                $query->where(
                    $query->getModel()->qualifyColumn('branch_id'),
                    $user->branch_id
                );
            } elseif (session()->has('branch_id')) {
                $query->where(
                    $query->getModel()->qualifyColumn('branch_id'),
                    session('branch_id')
                );
            }
        });

        static::creating(function ($model) {
            $user = Auth::user();

            if (!$user) {
                return;
            }

            $shopId = $user->shop_id ?? session('shop_id');

            if (!$shopId) {
                throw new RuntimeException('Shop context is required.');
            }

            $branchId = in_array(
                $user->role,
                ['branch_admin', 'branch_user'],
                true
            )
                ? $user->branch_id
                : session('branch_id');

            if (!$branchId) {
                throw new RuntimeException(
                    'Please select a branch before creating a record.'
                );
            }

            $branch = Branch::where('id', $branchId)
                ->where('shop_id', $shopId)
                ->where('is_active', true)
                ->first();

            if (!$branch) {
                throw new RuntimeException(
                    'Invalid or inactive branch selected.'
                );
            }

            $model->shop_id = $shopId;
            $model->branch_id = $branch->id;
        });
    }
}
