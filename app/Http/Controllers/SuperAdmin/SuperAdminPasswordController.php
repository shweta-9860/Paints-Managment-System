<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\SuperAdminSettingsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SuperAdminPasswordController extends Controller
{
    protected SuperAdminSettingsService $settings;

    public function __construct(SuperAdminSettingsService $settings)
    {
        $this->settings = $settings;
    }

    public function update(Request $request)
    {
        $user = auth('superadmin')->user();

        if (! $user) {
            abort(401);
        }

        $minLength = $this->settings->integer(
            'password_min_length',
            8
        );

        $validator = validator($request->all(), [
            'current_password' => [
                'required',
                'string',
            ],
            'new_password' => [
                'required',
                'string',
                'min:' . $minLength,
                'max:64',
                'confirmed',
            ],
        ], [
            'new_password.min' => "New password must contain at least {$minLength} characters.",
            'new_password.confirmed' => 'New password confirmation does not match.',
        ]);

        $validator->after(function ($validator) use ($request, $user) {

            $currentPassword = $request->input('current_password');
            $newPassword = $request->input('new_password');

            if (! Hash::check($currentPassword, $user->password)) {
                $validator->errors()->add(
                    'current_password',
                    'Your current password is incorrect.'
                );

                return;
            }

            if (Hash::check($newPassword, $user->password)) {
                $validator->errors()->add(
                    'new_password',
                    'New password must be different from your current password.'
                );

                return;
            }

            $checks = [
                'password_require_uppercase' => [
                    '/[A-Z]/',
                    'Password must contain at least one uppercase letter.',
                ],
                'password_require_lowercase' => [
                    '/[a-z]/',
                    'Password must contain at least one lowercase letter.',
                ],
                'password_require_number' => [
                    '/[0-9]/',
                    'Password must contain at least one number.',
                ],
                'password_require_special' => [
                    '/[^A-Za-z0-9]/',
                    'Password must contain at least one special character.',
                ],
            ];

            foreach ($checks as $setting => [$pattern, $message]) {
                if (
                    $this->settings->boolean($setting, false) &&
                    ! preg_match($pattern, $newPassword)
                ) {
                    $validator->errors()->add('new_password', $message);
                }
            }

            $reuseLimit = $this->settings->integer(
                'password_reuse_limit',
                0
            );

            if ($reuseLimit > 0) {
                $history = DB::table('super_admin_password_histories')
                    ->where('user_id', $user->id)
                    ->latest('created_at')
                    ->limit($reuseLimit)
                    ->get();

                foreach ($history as $record) {
                    if (Hash::check($newPassword, $record->password)) {
                        $validator->errors()->add(
                            'new_password',
                            'You cannot reuse one of your recently used passwords.'
                        );

                        break;
                    }
                }
            }
        });

        $validated = $validator->validate();

        DB::transaction(function () use ($user, $validated) {

            $reuseLimit = $this->settings->integer(
                'password_reuse_limit',
                0
            );

            if ($reuseLimit > 0) {
                DB::table('super_admin_password_histories')->insert([
                    'user_id' => $user->id,
                    'password' => $user->password,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $keepIds = DB::table('super_admin_password_histories')
                    ->where('user_id', $user->id)
                    ->latest('created_at')
                    ->limit($reuseLimit)
                    ->pluck('id');

                DB::table('super_admin_password_histories')
                    ->where('user_id', $user->id)
                    ->whereNotIn('id', $keepIds)
                    ->delete();
            }

            $user->password = $validated['new_password'];
            $user->save();
        });

        return redirect()
            ->route('superadmin.settings.index')
            ->with('success', 'Super Admin password changed successfully.');
    }
}
