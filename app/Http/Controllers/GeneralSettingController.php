<?php

namespace App\Http\Controllers;

use App\Models\ShopSetting;
use Cloudinary\Cloudinary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class GeneralSettingController extends Controller
{
    private function currentSettings(): ShopSetting
    {
        $user = Auth::user();

        // BelongsToBranch automatically applies the active branch scope.
        return ShopSetting::firstOrCreate(
            [
                'shop_id' => $user->shop_id,
            ],
            [
                'gst_rate' => 18,
                'gst_enabled' => true,
                'invoice_prefix' => 'ZPP',
                'invoice_sequence' => 0,
                'currency_code' => 'INR',
                'currency_symbol' => '₹',
                'default_payment_method' => 'cash',
                'show_gst_on_invoice' => true,
                'show_logo_on_invoice' => true,
            ]
        );
    }

    private function cloudinary(): Cloudinary
    {
        return new Cloudinary();
    }

    private function deleteCloudinaryLogo(?string $publicId): void
    {
        if (!$publicId) {
            return;
        }

        try {
            $this->cloudinary()
                ->uploadApi()
                ->destroy($publicId, [
                    'resource_type' => 'image',
                    'invalidate' => true,
                ]);
        } catch (Throwable $e) {
            // Do not interrupt settings updates if old asset deletion fails.
            Log::warning('Cloudinary logo deletion failed.', [
                'public_id' => $publicId,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function index()
    {
        $settings = $this->currentSettings();

        return view('general-settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'gst_enabled' => ['nullable', 'boolean'],
            'gst_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'invoice_prefix' => ['required', 'string', 'max:20'],
            'currency_code' => ['required', 'string', 'size:3'],
            'currency_symbol' => ['required', 'string', 'max:5'],
            'financial_year' => ['nullable', 'string', 'max:20'],

            'default_payment_method' => [
                'required',
                'in:cash,upi,card,bank_transfer',
            ],

            'show_gst_on_invoice' => ['nullable', 'boolean'],
            'show_logo_on_invoice' => ['nullable', 'boolean'],

            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'remove_logo' => ['nullable', 'boolean'],
        ]);

        $validated['gst_enabled'] = $request->boolean('gst_enabled');
        $validated['show_gst_on_invoice'] = $request->boolean('show_gst_on_invoice');
        $validated['show_logo_on_invoice'] = $request->boolean('show_logo_on_invoice');

        // Do not pass upload-only fields to the settings table.
        unset($validated['logo'], $validated['remove_logo']);

        $settings = $this->currentSettings();

        $oldPublicId = $settings->logo_public_id;

        /*
        |--------------------------------------------------------------------------
        | Remove Existing Logo
        |--------------------------------------------------------------------------
        */

        if ($request->boolean('remove_logo') && !$request->hasFile('logo')) {
            $settings->logo_url = null;
            $settings->logo_public_id = null;
            $settings->save();

            $this->deleteCloudinaryLogo($oldPublicId);

            $settings->update($validated);

            return redirect()
                ->route('general-settings.index')
                ->with('success', 'Shop logo removed successfully.');
        }

        /*
        |--------------------------------------------------------------------------
        | Upload New Logo to Cloudinary
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('logo')) {
            try {
                $user = Auth::user();

                $folder = 'zappaintpro/shop-' . $user->shop_id;

                if ($user->branch_id) {
                    $folder .= '/branch-' . $user->branch_id;
                }

                $upload = $this->cloudinary()
                    ->uploadApi()
                    ->upload(
                        $request->file('logo')->getRealPath(),
                        [
                            'folder' => $folder,
                            'resource_type' => 'image',
                            'overwrite' => false,
                        ]
                    );

                $newLogoUrl = $upload['secure_url'] ?? null;
                $newPublicId = $upload['public_id'] ?? null;

                if (!$newLogoUrl || !$newPublicId) {
                    throw new \RuntimeException(
                        'Cloudinary did not return the logo URL or public ID.'
                    );
                }

                // Save new logo before deleting the old one.
                $settings->logo_url = $newLogoUrl;
                $settings->logo_public_id = $newPublicId;
                $settings->save();

                $this->deleteCloudinaryLogo($oldPublicId);

            } catch (Throwable $e) {
                Log::error('Cloudinary logo upload failed.', [
                    'error' => $e->getMessage(),
                ]);

                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Logo upload failed. Please check Cloudinary configuration and try again.');
            }
        }

        $settings->update($validated);

        return redirect()
            ->route('general-settings.index')
            ->with('success', 'General settings updated successfully.');
    }
}
