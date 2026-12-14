<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class BranchUserController extends Controller
{
    /**
     * Only Main Admin can manage branch users.
     */
    private function authorizeMainAdmin(): void
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->role === 'main_admin' &&
            auth()->user()->shop_id !== null,
            403,
            'Only Main Admin can manage branch users.'
        );
    }

    /**
     * Display all branch users of the current shop.
     */
    public function index()
    {
        $this->authorizeMainAdmin();

        $shopId = auth()->user()->shop_id;

        $users = User::with('branch')
            ->where('shop_id', $shopId)
            ->where('role', 'branch_admin')
            ->latest()
            ->paginate(10);

        $totalUsers = User::where('shop_id', $shopId)
            ->where('role', 'branch_admin')
            ->count();

        $totalBranches = Branch::where('shop_id', $shopId)->count();

        return view('branch_users.index', compact(
            'users',
            'totalUsers',
            'totalBranches'
        ));
    }

    /**
     * Show create user form.
     */
    public function create()
    {
        $this->authorizeMainAdmin();

        $branches = Branch::where('shop_id', auth()->user()->shop_id)
            ->where('is_active', true)
            ->orderBy('branch_name')
            ->get();

        return view('branch_users.create', compact('branches'));
    }

    /**
     * Store a new branch user.
     */
    public function store(Request $request)
    {
        $this->authorizeMainAdmin();

        $shopId = auth()->user()->shop_id;

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'username' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                'unique:users,username',
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')
                    ->where('shop_id', $shopId)
                    ->where('is_active', true),
            ],

            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
            'shop_id' => $shopId,
            'branch_id' => $validated['branch_id'],
            'role' => 'branch_admin',
        ]);

        return redirect()
            ->route('branch-users.index')
            ->with('success', 'Branch user created successfully.');
    }

    /**
     * Show edit user form.
     */
    public function edit(User $user)
    {
        $this->authorizeMainAdmin();

        abort_unless(
            (int) $user->shop_id === (int) auth()->user()->shop_id &&
            $user->role === 'branch_admin',
            404
        );

        $branches = Branch::where('shop_id', auth()->user()->shop_id)
            ->where(function ($query) use ($user) {
                $query->where('is_active', true)
                    ->orWhere('id', $user->branch_id);
            })
            ->orderBy('branch_name')
            ->get();

        return view('branch_users.edit', compact('user', 'branches'));
    }

    /**
     * Update branch user details.
     */
    public function update(Request $request, User $user)
    {
        $this->authorizeMainAdmin();

        abort_unless(
            (int) $user->shop_id === (int) auth()->user()->shop_id &&
            $user->role === 'branch_admin',
            404
        );

        $shopId = auth()->user()->shop_id;

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'username' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('users', 'username')->ignore($user->id),
            ],

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'branch_id' => [
                'required',
                Rule::exists('branches', 'id')
                    ->where('shop_id', $shopId)
                    ->where('is_active', true),
            ],

            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['email'] ?? null;
        $user->branch_id = $validated['branch_id'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()
            ->route('branch-users.index')
            ->with('success', 'Branch user updated successfully.');
    }

/**
 * Activate or deactivate a branch user.
 */
public function toggleStatus(User $user)
{
    // Only Main Admin can manage branch user status.
    $this->authorizeMainAdmin();

    // Ensure user belongs to the same shop and is a branch admin.
    abort_unless(
        (int) $user->shop_id === (int) auth()->user()->shop_id &&
        $user->role === 'branch_admin',
        404
    );

    // Toggle user status.
    $user->is_active = !$user->is_active;
    $user->save();

    // Success message.
    $message = $user->is_active
        ? 'Branch user activated successfully. They can now login.'
        : 'Branch user deactivated successfully. They will be logged out on their next request.';

    return redirect()
        ->route('branch-users.index')
        ->with('success', $message);
}

}
