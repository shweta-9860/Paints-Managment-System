<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class BranchManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = Branch::with('shop')->latest();

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('branch_name', 'like', "%{$search}%")
                    ->orWhere('branch_code', 'like', "%{$search}%")
                    ->orWhereHas('shop', function ($shopQuery) use ($search) {
                        $shopQuery->where('shop_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('shop_id')) {
            $query->where('shop_id', $request->shop_id);
        }

        if ($request->status === 'active') {
            $query->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $branches = $query->paginate(10)->withQueryString();

        $totalBranches = Branch::count();
        $activeBranches = Branch::where('is_active', true)->count();
        $inactiveBranches = Branch::where('is_active', false)->count();
        $totalShops = Shop::count();

        $shops = Shop::orderBy('shop_name')->get();

        return view('superadmin.branches.index', compact(
            'branches',
            'totalBranches',
            'activeBranches',
            'inactiveBranches',
            'totalShops',
            'shops'
        ));
    }

    public function create()
    {
        $shops = Shop::where('is_active', true)
            ->orderBy('shop_name')
            ->get();

        return view('superadmin.branches.create', compact('shops'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'branch_code' => strtoupper(trim((string) $request->branch_code)),
            'username' => strtolower(trim((string) $request->username)),
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $validated = $request->validate([
            'shop_id' => [
                'required',
                Rule::exists('shops', 'id')->where('is_active', true),
            ],

            'branch_name' => 'required|string|max:255',

            'branch_code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('branches', 'branch_code')
                    ->where('shop_id', $request->shop_id),
            ],

            'phone' => 'nullable|digits:10',
            'address' => 'nullable|string|max:2000',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|digits:6',

            'admin_name' => 'required|string|max:255',

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'username' => [
                'required',
                'string',
                'min:4',
                'max:50',
                'alpha_dash',
                Rule::unique('users', 'username'),
            ],

            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required' => 'Branch Admin email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered.',
            'username.unique' => 'This username is already taken. Please choose another username.',
            'username.alpha_dash' => 'Username can contain only letters, numbers, dashes and underscores.',
        ]);

        DB::transaction(function () use ($validated) {

            $branch = Branch::create([
                'shop_id' => $validated['shop_id'],
                'branch_name' => $validated['branch_name'],
                'branch_code' => $validated['branch_code'],
                'phone' => $validated['phone'] ?? null,
                'address' => $validated['address'] ?? null,
                'city' => $validated['city'] ?? null,
                'state' => $validated['state'] ?? null,
                'pincode' => $validated['pincode'] ?? null,
                'is_main' => false,
                'is_active' => true,
            ]);

            User::create([
                'name' => $validated['admin_name'],
                'email' => $validated['email'],
                'username' => $validated['username'],
                'password' => Hash::make($validated['password']),
                'shop_id' => $branch->shop_id,
                'branch_id' => $branch->id,
                'role' => 'branch_admin',
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('superadmin.branches.index')
            ->with('success', 'Branch and Branch Admin login created successfully.');
    }

    public function edit(Branch $branch)
    {
        abort_if($branch->is_main, 403, 'Main Branch cannot be edited here.');

        $branch->load('shop');

        $branchAdmin = User::where('branch_id', $branch->id)
            ->where('shop_id', $branch->shop_id)
            ->where('role', 'branch_admin')
            ->first();

        return view('superadmin.branches.edit', compact(
            'branch',
            'branchAdmin'
        ));
    }

    public function update(Request $request, Branch $branch)
    {
        abort_if($branch->is_main, 403, 'Main Branch cannot be edited here.');

        $request->merge([
            'branch_code' => strtoupper(trim((string) $request->branch_code)),
        ]);

        $validated = $request->validate([
            'branch_name' => 'required|string|max:255',

            'branch_code' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('branches', 'branch_code')
                    ->where('shop_id', $branch->shop_id)
                    ->ignore($branch->id),
            ],

            'phone' => 'nullable|digits:10',
            'address' => 'nullable|string|max:2000',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|digits:6',
        ]);

        $branch->update([
            'branch_name' => $validated['branch_name'],
            'branch_code' => $validated['branch_code'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
            'state' => $validated['state'] ?? null,
            'pincode' => $validated['pincode'] ?? null,
        ]);

        return redirect()
            ->route('superadmin.branches.index')
            ->with('success', 'Branch information updated successfully. Admin login credentials remain unchanged.');
    }

    public function updateStatus(Branch $branch)
    {
        abort_if($branch->is_main, 403, 'Main Branch status cannot be changed.');

        $newStatus = !$branch->is_active;

        if ($newStatus && !$branch->shop->is_active) {
            return redirect()
                ->route('superadmin.branches.index')
                ->with('error', 'This branch cannot be activated because its shop is inactive.');
        }

        $branch->update([
            'is_active' => $newStatus,
        ]);

        return redirect()
            ->route('superadmin.branches.index')
            ->with(
                'success',
                $newStatus
                    ? 'Branch activated successfully.'
                    : 'Branch deactivated successfully.'
            );
    }
}
