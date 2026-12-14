<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $shopId = $user->shop_id;

        abort_unless($shopId, 403, 'Shop context is required.');

        $query = AuditLog::query()
            ->where('shop_id', $shopId);

        // Enforce branch isolation.
        if ($user->role === 'branch_admin') {
            abort_unless($user->branch_id, 403);

            $query->where('branch_id', $user->branch_id);
        } else {
            $branchId = session('branch_id');

            if (!$branchId) {
                $query->whereRaw('1 = 0');
            } else {
                $validBranch = Branch::query()
                    ->where('id', $branchId)
                    ->where('shop_id', $shopId)
                    ->exists();

                abort_unless($validBranch, 403, 'Invalid branch context.');

                $query->where('branch_id', $branchId);
            }
        }

        $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'module' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'string', 'max:50'],
            'user_id' => ['nullable', 'integer'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('description', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('auditable_type', 'like', "%{$search}%")
                    ->orWhere('auditable_id', 'like', "%{$search}%")
                    ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('module')) {
            $query->where('module', $request->input('module'));
        }

        if ($request->filled('action')) {
            $query->where('action', $request->input('action'));
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->input('from_date'));
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->input('to_date'));
        }

        $logs = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // Filter dropdown values are also branch/shop restricted.
        $filterQuery = AuditLog::query()
            ->where('shop_id', $shopId);

        if ($user->role === 'branch_admin') {
            $filterQuery->where('branch_id', $user->branch_id);
        } elseif (session()->has('branch_id')) {
            $filterQuery->where('branch_id', session('branch_id'));
        } else {
            $filterQuery->whereRaw('1 = 0');
        }

        $modules = (clone $filterQuery)
            ->whereNotNull('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        $actions = (clone $filterQuery)
            ->whereNotNull('action')
            ->distinct()
            ->orderBy('action')
            ->pluck('action');

        $users = User::query()
            ->where('shop_id', $shopId)
            ->when(
                $user->role === 'branch_admin',
                fn ($q) => $q->where('branch_id', $user->branch_id)
            )
            ->when(
                $user->role !== 'branch_admin' && session()->has('branch_id'),
                fn ($q) => $q->where('branch_id', session('branch_id'))
            )
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('audit-logs.index', compact(
            'logs',
            'modules',
            'actions',
            'users'
        ));
    }
}