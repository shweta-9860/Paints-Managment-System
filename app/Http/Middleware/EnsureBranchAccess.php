<?php

namespace App\Http\Middleware;

use App\Models\Branch;
use App\Models\Shop;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureBranchAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user->shop_id) {
            abort(403, 'Shop access is not configured for this account.');
        }

        $shop = Shop::where('id', $user->shop_id)
            ->where('is_active', true)
            ->first();

        if (!$shop) {
            abort(403, 'Your shop is inactive or unavailable.');
        }

        // Main Admin can access the shop and switch branches.
        if ($user->role === 'main_admin') {
            if ((int) $request->session()->get('shop_id') !== (int) $user->shop_id) {
                $request->session()->put('shop_id', $user->shop_id);
            }

            return $next($request);
        }

        // Branch Admin and Branch User are restricted to assigned branch.
        if (!in_array($user->role, ['branch_admin', 'branch_user'], true)) {
            abort(403, 'You do not have permission to access this section.');
        }

        if (!$user->branch_id) {
            abort(403, 'No branch is assigned to your account.');
        }

        $branch = Branch::where('id', $user->branch_id)
            ->where('shop_id', $user->shop_id)
            ->where('is_active', true)
            ->first();

        if (!$branch) {
            abort(403, 'Your assigned branch is inactive or unavailable.');
        }

        if (
            (int) $request->session()->get('shop_id') !== (int) $user->shop_id ||
            (int) $request->session()->get('branch_id') !== (int) $user->branch_id
        ) {
            abort(403, 'Your branch session is invalid. Please login again.');
        }

        return $next($request);
    }
}
