<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('superadmin');

        /*
        |--------------------------------------------------------------------------
        | Check Super Admin Authentication
        |--------------------------------------------------------------------------
        */

        if (!$guard->check()) {
            return redirect()
                ->route('superadmin.login')
                ->withErrors([
                    'username' => 'Please login as Super Admin to continue.',
                ]);
        }

        $user = $guard->user();

        /*
        |--------------------------------------------------------------------------
        | Validate Super Admin Role
        |--------------------------------------------------------------------------
        */

        if (!$user || $user->role !== 'super_admin') {

            $guard->logout();

            return redirect()
                ->route('superadmin.login')
                ->withErrors([
                    'username' => 'You are not authorized to access the Super Admin Panel.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Account Status
        |--------------------------------------------------------------------------
        */

        if (!$user->is_active) {

            $guard->logout();

            return redirect()
                ->route('superadmin.login')
                ->withErrors([
                    'username' => 'Your Super Admin account is deactivated. Please contact the system administrator.',
                ]);
        }

        return $next($request);
    }
}
