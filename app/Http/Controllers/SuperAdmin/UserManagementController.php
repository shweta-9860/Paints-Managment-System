<?php
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    /**
     * Available modules for Branch User permissions.
     */
    private function availableModules(): array
    {
        return [
            'dashboard' => 'Dashboard',
            'brands' => 'Brands',
            'categories' => 'Categories',
            'products' => 'Products & Variants',
            'customers' => 'Customers',
            'inventory' => 'Inventory & Stock',
            'stock_adjustments' => 'Stock Adjustments',
            'stock_counts' => 'Physical Stock Verification',
            'suppliers' => 'Suppliers',
            'purchases' => 'Purchase Management',
            'paint_finishes' => 'Paint Finishes',
            'colour_shades' => 'Colour Shades',
            'colour_mixing' => 'Colour Mixing',
            'pos' => 'POS Billing',
            'sales_returns' => 'Sales Returns',
            'expenses' => 'Expenses',
            'accounting' => 'Accounting & Cashbook',
            'reports' => 'Reports & Analytics',
            'contractors' => 'Contractor Management',
            'quotations' => 'Quotations',
            'paint_calculator' => 'Paint Calculator',
        ];
    }

    /**
     * Display Branch Users.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'branch_user')
            ->with(['shop', 'branch']);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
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

        $users = $query->latest()->paginate(15)->withQueryString();

        $totalUsers = User::where('role', 'branch_user')->count();

        $activeUsers = User::where('role', 'branch_user')
            ->where('is_active', true)
            ->count();

        $inactiveUsers = User::where('role', 'branch_user')
            ->where('is_active', false)
            ->count();

        $shops = Shop::orderBy('shop_name')->get();

        return view('superadmin.users.index', compact(
            'users',
            'totalUsers',
            'activeUsers',
            'inactiveUsers',
            'shops'
        ));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        $shops = Shop::where('is_active', true)
            ->orderBy('shop_name')
            ->get();

        $branches = Branch::where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        return view('superadmin.users.create', compact(
            'shops',
            'branches'
        ));
    }

    /**
     * Store a new Branch User.
     */
    public function store(Request $request)
    {
        $request->merge([
            'username' => strtolower(trim((string) $request->username)),
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'username' => [
                'required',
                'string',
                'alpha_dash',
                'min:4',
                'max:50',
                'unique:users,username',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'shop_id' => [
                'required',
                'exists:shops,id',
            ],

            'branch_id' => [
                'required',
                'exists:branches,id',
            ],
        ]);

        $shop = Shop::where('id', $validated['shop_id'])
            ->where('is_active', true)
            ->first();

        if (!$shop) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['shop_id' => 'Please select an active shop.']);
        }

        $branch = Branch::where('id', $validated['branch_id'])
            ->where('shop_id', $shop->id)
            ->where('is_active', true)
            ->first();

        if (!$branch) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['branch_id' => 'Please select an active branch belonging to the selected shop.']);
        }

        DB::transaction(function () use ($validated) {
            User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'shop_id' => $validated['shop_id'],
                'branch_id' => $validated['branch_id'],
                'role' => 'branch_user',
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('superadmin.users.index')
            ->with('success', 'Branch User created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(User $user)
    {
        $this->ensureBranchUser($user);

        $shops = Shop::where('is_active', true)
            ->orderBy('shop_name')
            ->get();

        $branches = Branch::where('shop_id', $user->shop_id)
            ->where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        return view('superadmin.users.edit', compact(
            'user',
            'shops',
            'branches'
        ));
    }

    /**
     * Update Branch User.
     */
    public function update(Request $request, User $user)
    {
        $this->ensureBranchUser($user);

        $request->merge([
            'username' => strtolower(trim((string) $request->username)),
            'email' => strtolower(trim((string) $request->email)),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'username' => [
                'required',
                'string',
                'alpha_dash',
                'min:4',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
            ],

            'shop_id' => [
                'required',
                'exists:shops,id',
            ],

            'branch_id' => [
                'required',
                'exists:branches,id',
            ],
        ]);

        $shop = Shop::where('id', $validated['shop_id'])
            ->where('is_active', true)
            ->first();

        if (!$shop) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['shop_id' => 'Please select an active shop.']);
        }

        $branch = Branch::where('id', $validated['branch_id'])
            ->where('shop_id', $shop->id)
            ->where('is_active', true)
            ->first();

        if (!$branch) {
            return back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->withErrors(['branch_id' => 'Please select an active branch belonging to the selected shop.']);
        }

        $branchChanged =
            (int) $user->shop_id !== (int) $validated['shop_id'] ||
            (int) $user->branch_id !== (int) $validated['branch_id'];

        DB::transaction(function () use ($user, $validated, $branchChanged) {
            $user->name = $validated['name'];
            $user->username = $validated['username'];
            $user->email = $validated['email'];
            $user->shop_id = $validated['shop_id'];
            $user->branch_id = $validated['branch_id'];

            if (!empty($validated['password'])) {
                $user->password = $validated['password'];
            }

            $user->save();

            // Revoke old sessions if the user's assigned branch changes.
            if ($branchChanged) {
                $this->revokeUserSessions($user);
            }
        });

        return redirect()
            ->route('superadmin.users.index')
            ->with('success', 'Branch User updated successfully.');
    }

    /**
     * Activate or deactivate a Branch User.
     */
    public function updateStatus(User $user)
    {
        $this->ensureBranchUser($user);

        if (!$user->is_active) {
            $shop = Shop::where('id', $user->shop_id)
                ->where('is_active', true)
                ->first();

            $branch = Branch::where('id', $user->branch_id)
                ->where('shop_id', $user->shop_id)
                ->where('is_active', true)
                ->first();

            if (!$shop || !$branch) {
                return back()->with(
                    'error',
                    'Cannot activate this user because the assigned shop or branch is inactive.'
                );
            }
        }

        $user->is_active = !$user->is_active;
        $user->save();

        if (!$user->is_active) {
            $this->revokeUserSessions($user);
        }

        return back()->with(
            'success',
            $user->is_active
                ? 'Branch User activated successfully.'
                : 'Branch User deactivated and active database sessions revoked.'
        );
    }

    /**
     * Display module permissions.
     */
   
/**
 * Display module permissions.
 */
public function permissions(User $user)
{
    $this->ensureBranchUser($user);

    $modules = $this->availableModules();

    $assignedPermissions = $user->modulePermissions()
        ->pluck('module_key')
        ->toArray();

    // Provide both variable names for Blade compatibility.
    $permissions = $assignedPermissions;

    return view('superadmin.users.permissions', compact(
        'user',
        'modules',
        'assignedPermissions',
        'permissions'
    ));
}

/**
 * Save module permissions.
 */
public function updatePermissions(Request $request, User $user)
{
    $this->ensureBranchUser($user);

    // Accept both field names used by possible Blade versions.
    $submittedPermissions = $request->input(
        'permissions',
        $request->input('module_keys', [])
    );

    $request->merge([
        'permissions' => $submittedPermissions,
    ]);

    $validated = $request->validate([
        'permissions' => ['nullable', 'array'],
        'permissions.*' => [
            'required',
            'string',
            Rule::in(array_keys($this->availableModules())),
        ],
    ]);

    $permissions = array_values(array_unique(
        $validated['permissions'] ?? []
    ));

    DB::transaction(function () use ($user, $permissions) {
        $user->modulePermissions()->delete();

        foreach ($permissions as $moduleKey) {
            $user->modulePermissions()->create([
                'module_key' => $moduleKey,
            ]);
        }
    });

    return redirect()
        ->route('superadmin.users.permissions', $user->id)
        ->with('success', 'Module permissions updated successfully.');
}

    /**
     * Ensure only Branch User accounts are managed here.
     */
    private function ensureBranchUser(User $user): void
    {
        abort_unless($user->role === 'branch_user', 404);
    }

    /**
     * Revoke database-backed sessions for a user.
     */
    private function revokeUserSessions(User $user): void
    {
        if (
            config('session.driver') === 'database' &&
            Schema::hasTable(config('session.table', 'sessions'))
        ) {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->delete();
        }
    }
}
