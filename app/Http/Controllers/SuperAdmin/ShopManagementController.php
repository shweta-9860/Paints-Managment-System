<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Models\Branch;
use App\Models\User;
use App\Notifications\SuperAdminSystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ShopManagementController extends Controller
{
    /**
     * Display Shop Management Dashboard and Directory.
     */
    public function index(Request $request)
    {
        $totalShops = Shop::count();

        $activeShops = Shop::where('is_active', true)->count();

        $inactiveShops = Shop::where('is_active', false)->count();

        $totalBranches = Branch::count();

        $totalShopAdmins = User::where('role', 'main_admin')
            ->whereNotNull('shop_id')
            ->count();

        $shopsQuery = Shop::query()
            ->withCount(['branches', 'users'])
            ->with('mainAdmin:id,shop_id,name,email');

        // Search
        if ($request->filled('search')) {
            $search = trim($request->search);

            $shopsQuery->where(function ($query) use ($search) {
                $query->where('shop_name', 'like', "%{$search}%")
                    ->orWhere('legal_name', 'like', "%{$search}%")
                    ->orWhere('gstin', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Status Filter
        if ($request->status === 'active') {
            $shopsQuery->where('is_active', true);
        } elseif ($request->status === 'inactive') {
            $shopsQuery->where('is_active', false);
        }

        $shops = $shopsQuery
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('superadmin.shops.index', compact(
            'totalShops',
            'activeShops',
            'inactiveShops',
            'totalBranches',
            'totalShopAdmins',
            'shops'
        ));
    }

    /**
     * Show Add Shop Form.
     */
    public function create()
    {
        return view('superadmin.shops.create');
    }

    /**
     * Store New Shop, Main Branch and Main Admin.
     */
    public function store(Request $request)
    {
        $request->merge([
            'gstin' => $request->filled('gstin')
                ? strtoupper(trim($request->gstin))
                : null,
        ]);

        $validated = $request->validate([

            // Shop Information
            'shop_name' => 'required|string|max:255',
            'legal_name' => 'nullable|string|max:255',

            'gstin' => [
                'nullable',
                'string',
                'size:15',
                Rule::unique('shops', 'gstin'),
            ],

            'phone' => 'nullable|digits:10',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'pincode' => 'nullable|digits:6',

            // Main Admin Information
            'owner_name' => 'required|string|max:255',

            'username' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('users', 'username'),
            ],

            'admin_email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email'),
            ],

            'admin_password' => 'required|string|min:8|confirmed',
        ]);

        try {

            $createdShop = DB::transaction(function () use ($validated) {

                // Create Shop
                $shop = Shop::create([
                    'shop_name' => $validated['shop_name'],
                    'legal_name' => $validated['legal_name'] ?? null,
                    'gstin' => $validated['gstin'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'state' => $validated['state'] ?? null,
                    'pincode' => $validated['pincode'] ?? null,
                    'is_active' => true,
                ]);

                // Create Main Branch
                $branch = Branch::create([
                    'shop_id' => $shop->id,
                    'branch_name' => 'Main Branch',
                    'branch_code' => 'MAIN',
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'city' => $validated['city'] ?? null,
                    'state' => $validated['state'] ?? null,
                    'pincode' => $validated['pincode'] ?? null,
                    'is_main' => true,
                    'is_active' => true,
                ]);

                // Create Main Admin
                User::create([
                    'name' => $validated['owner_name'],
                    'username' => $validated['username'],
                    'email' => $validated['admin_email'],
                    'password' => Hash::make($validated['admin_password']),
                    'shop_id' => $shop->id,
                    'branch_id' => $branch->id,
                    'role' => 'main_admin',
                    'is_active' => true,
                ]);

                return $shop;
            });

            // Send notification after successful transaction.
            try {
                User::where('role', 'super_admin')
                    ->each(function ($admin) use ($createdShop) {
                        $admin->notify(new SuperAdminSystemNotification(
                            'success',
                            'New Shop Created',
                            'A new shop "' . $createdShop->shop_name . '" has been successfully registered.',
                            'fas fa-store',
                            '/superadmin/shops',
                            [
                                'event' => 'shop_created',
                                'shop_id' => $createdShop->id,
                            ]
                        ));
                    });
            } catch (\Throwable $notificationException) {
                report($notificationException);
            }

            return redirect()
                ->route('superadmin.shops.index')
                ->with(
                    'success',
                    'Shop, Main Branch and Main Admin account created successfully.'
                );

        } catch (\Throwable $e) {

            report($e);

            return back()
                ->withInput($request->except([
                    'admin_password',
                    'admin_password_confirmation',
                ]))
                ->with(
                    'error',
                    'Unable to create shop. Please check the information and try again.'
                );
        }
    }

    /**
     * Show Edit Shop Form.
     */
    public function edit(Shop $shop)
    {
        return view('superadmin.shops.edit', compact('shop'));
    }

    /**
     * Update Shop Details.
     */
    public function update(Request $request, Shop $shop)
    {
        $validated = $request->validate([
            'shop_name' => 'required|string|max:255',
            'legal_name' => 'nullable|string|max:255',

            'gstin' => [
                'nullable',
                'string',
                'size:15',
                Rule::unique('shops', 'gstin')->ignore($shop->id),
            ],

            'phone' => 'nullable|digits:10',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'pincode' => 'nullable|digits:6',
        ]);

        $shop->update($validated);

        return redirect()
            ->route('superadmin.shops.index')
            ->with('success', 'Shop details updated successfully.');
    }

    /**
     * Update Shop Active / Inactive Status.
     */
    public function updateStatus(Request $request, Shop $shop)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $shop->is_active = $validated['status'] === 'active';

        $shop->save();

        $message = $shop->is_active
            ? 'Shop activated successfully.'
            : 'Shop deactivated successfully. All shop users will be blocked from accessing their accounts.';

        return redirect()
            ->route('superadmin.shops.index')
            ->with('success', $message);
    }
}
