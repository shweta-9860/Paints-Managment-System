<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BranchSwitchController extends Controller
{
    public function switch(Request $request)
    {
        $user = Auth::user();

        if (!$user || $user->role !== 'main_admin') {
            abort(403, 'Unauthorized branch switching.');
        }

        $request->validate([
            'branch_id' => ['required'],
        ]);

        // All Branches: Keep Main Admin logged in.
        if ($request->branch_id === 'all') {
            session()->forget('branch_id');

            return redirect()
                ->route('dashboard')
                ->with('success', 'All branches selected.');
        }

        $request->validate([
            'branch_id' => ['required', 'integer'],
        ]);

        $branch = Branch::where('id', $request->branch_id)
            ->where('shop_id', $user->shop_id)
            ->where('is_active', true)
            ->first();

        if (!$branch) {
            return back()->withErrors([
                'branch_id' => 'Invalid or inactive branch selected.'
            ]);
        }

        $shopId = $user->shop_id;
        $branchId = $branch->id;

        // Logout Main Admin.
        Auth::logout();

        // Regenerate session and preserve selected branch context.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $request->session()->put([
            'pending_shop_id' => $shopId,
            'pending_branch_id' => $branchId,
        ]);

        // Open existing login page.
        return redirect()->route('login')
            ->with('success', $branch->branch_name . ' selected. Please login as Branch Admin.');
    }
}
