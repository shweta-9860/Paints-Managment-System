<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    /**
     * Display change password page.
     */
    public function edit()
    {
        return view('auth.change-password');
    }

    /**
     * Update authenticated user's password.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ], [
            'current_password.current_password' =>
                'Your current password is incorrect.',

            'password.min' =>
                'New password must contain at least 8 characters.',

            'password.confirmed' =>
                'New password confirmation does not match.',

            'password.different' =>
                'New password must be different from your current password.',
        ]);

        $user = Auth::user();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('password.change')
            ->with('success', 'Your password has been changed successfully.');
    }
}
