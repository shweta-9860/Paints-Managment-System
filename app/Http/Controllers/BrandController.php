<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Cloudinary\Cloudinary as CloudinaryClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class BrandController extends Controller
{
    private function cloudinary(): CloudinaryClient
    {
        return new CloudinaryClient(config('cloudinary.cloud_url'));
    }

    public function index(Request $request)
    {
        $brands = Brand::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('brand_name', 'like', "%{$search}%")
                      ->orWhere('brand_code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('brands.index', compact('brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_name' => 'required|string|max:100|unique:brands,brand_name',
            'brand_code' => 'nullable|string|max:30|unique:brands,brand_code',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $uploadedPublicId = null;

        try {
            if ($request->hasFile('logo')) {
                $upload = $this->cloudinary()->uploadApi()->upload(
                    $request->file('logo')->getRealPath(),
                    [
                        'folder' => 'zap-paint-pro/brands',
                        'resource_type' => 'image',
                        'use_filename' => true,
                        'unique_filename' => true,
                    ]
                );

                $validated['logo'] = $upload['secure_url'];
                $uploadedPublicId = $upload['public_id'];
                $validated['logo_public_id'] = $uploadedPublicId;
            }

            $validated['is_active'] = $request->boolean('is_active');

            Brand::create($validated);

            return redirect()->route('brands.index')
                ->with('success', 'Brand added successfully.');

        } catch (Throwable $e) {
            if ($uploadedPublicId) {
                try {
                    $this->cloudinary()->uploadApi()->destroy($uploadedPublicId);
                } catch (Throwable $cleanupError) {
                    Log::error('Cloudinary cleanup failed: '.$cleanupError->getMessage());
                }
            }

            throw $e;
        }
    }

    public function edit(Brand $brand)
    {
        return view('brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'brand_name' => 'required|string|max:100|unique:brands,brand_name,' . $brand->id,
            'brand_code' => 'nullable|string|max:30|unique:brands,brand_code,' . $brand->id,
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $oldPublicId = $brand->logo_public_id;
        $newPublicId = null;

        try {
            if ($request->hasFile('logo')) {
                $upload = $this->cloudinary()->uploadApi()->upload(
                    $request->file('logo')->getRealPath(),
                    [
                        'folder' => 'zap-paint-pro/brands',
                        'resource_type' => 'image',
                        'use_filename' => true,
                        'unique_filename' => true,
                    ]
                );

                $validated['logo'] = $upload['secure_url'];
                $newPublicId = $upload['public_id'];
                $validated['logo_public_id'] = $newPublicId;
            }

            $validated['is_active'] = $request->boolean('is_active');

            $brand->update($validated);

        } catch (Throwable $e) {
            if ($newPublicId) {
                try {
                    $this->cloudinary()->uploadApi()->destroy($newPublicId);
                } catch (Throwable $cleanupError) {
                    Log::error('Cloudinary cleanup failed: '.$cleanupError->getMessage());
                }
            }

            throw $e;
        }

        // Delete previous Cloudinary image only after successful database update.
        if ($newPublicId && $oldPublicId) {
            try {
                $this->cloudinary()->uploadApi()->destroy($oldPublicId);
            } catch (Throwable $e) {
                Log::error('Old Brand logo deletion failed: '.$e->getMessage());
            }
        }

        return redirect()->route('brands.index')
            ->with('success', 'Brand updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        $publicId = $brand->logo_public_id;

        $brand->delete();

        if ($publicId) {
            try {
                $this->cloudinary()->uploadApi()->destroy($publicId);
            } catch (Throwable $e) {
                Log::error('Brand logo deletion failed: '.$e->getMessage());

                return redirect()->route('brands.index')
                    ->with('warning', 'Brand deleted, but its Cloudinary logo could not be deleted.');
            }
        }

        return redirect()->route('brands.index')
            ->with('success', 'Brand deleted successfully.');
    }

    public function toggleStatus(Brand $brand)
    {
        $brand->update([
            'is_active' => !$brand->is_active,
        ]);

        return redirect()->route('brands.index')
            ->with('success', 'Brand status updated successfully.');
    }
}
