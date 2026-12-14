<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('web');

        if (!$guard->check()) {
            return $next($request);
        }

        $user = $guard->user();

        $shopRoles = ['main_admin', 'branch_admin', 'branch_user'];

        if (in_array($user->role, $shopRoles, true)) {
            $accountInactive = !$user->is_active;

            $shopInactive = false;
            $branchInactive = false;

            if ($user->shop_id) {
                $shop = $user->shop;
                $shopInactive = !$shop || !$shop->is_active;
            } else {
                $shopInactive = true;
            }

            if (in_array($user->role, ['branch_admin', 'branch_user'], true)) {
                if ($user->branch_id) {
                    $branch = $user->branch;

                    $branchInactive = !$branch
                        || !$branch->is_active
                        || (int) $branch->shop_id !== (int) $user->shop_id;
                } else {
                    $branchInactive = true;
                }
            }

            if ($accountInactive || $shopInactive || $branchInactive) {
                $guard->logout();

                $request->session()->invalidate();
                $request->session()->regenerateToken();

                if ($shopInactive) {
                    $message = 'Your shop account has been deactivated by Super Admin. Please contact support.';
                } elseif ($branchInactive) {
                    $message = 'Your assigned branch is inactive or unavailable. Please contact your administrator.';
                } else {
                    $message = 'Your account has been deactivated. Please contact your administrator.';
                }

                return redirect()
                    ->route('login')
                    ->withErrors(['username' => $message]);
            }
        }

        return $next($request);
    }
}
