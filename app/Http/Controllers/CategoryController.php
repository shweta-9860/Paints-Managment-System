<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    // ==========================================
    // CATEGORY LIST
    // ==========================================

    public function index(Request $request)
    {
        $query = Category::whereNull('parent_id')
            ->with(['children' => function ($query) {
                $query->orderBy('category_name');
            }]);

        // SEARCH MAIN + SUBCATEGORY
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('category_name', 'like', "%{$search}%")
                    ->orWhere('category_code', 'like', "%{$search}%")
                    ->orWhereHas('children', function ($subQuery) use ($search) {
                        $subQuery->where('category_name', 'like', "%{$search}%")
                            ->orWhere('category_code', 'like', "%{$search}%");
                    });
            });
        }

        // STATUS FILTER
        if ($request->status !== null && $request->status !== '') {
            $status = (bool) $request->status;

            $query->where('is_active', $status);
        }

        // MAIN CATEGORY PAGINATION
        $categories = $query
            ->orderBy('category_name')
            ->paginate(10)
            ->withQueryString();

        // STATISTICS
        $totalCategories = Category::whereNull('parent_id')->count();

        $totalSubCategories = Category::whereNotNull('parent_id')->count();

        $activeCategories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->count();

        return view('categories.index', compact(
            'categories',
            'totalCategories',
            'totalSubCategories',
            'activeCategories'
        ));
    }


    // ==========================================
    // CREATE CATEGORY PAGE
    // ==========================================

    public function create(Request $request)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('category_name')
            ->get();

        $selectedParentId = $parentCategories
            ->contains('id', $request->input('parent_id'))
                ? $request->input('parent_id')
                : null;

        return view('categories.create', compact(
            'parentCategories',
            'selectedParentId'
        ));
    }


    // ==========================================
    // STORE MAIN CATEGORY + SUB-CATEGORIES
    // ==========================================

    public function store(Request $request)
    {
        $validated = $request->validate([
            'main_category_name' => 'required|string|max:255',

            'main_category_code' => [
                'required',
                'string',
                'max:100',
                'unique:categories,category_code',
            ],

            'main_description' => 'nullable|string',

            'main_image_url' => 'nullable|url|max:2048',

            'main_is_active' => 'nullable|boolean',

            'sub_categories' => 'required|array|min:1',

            'sub_categories.*.category_name' => 'required|string|max:255',

            'sub_categories.*.category_code' => [
                'required',
                'string',
                'max:100',
                'distinct',
                'unique:categories,category_code',
            ],
        ]);

        DB::transaction(function () use ($request, $validated) {

            // CREATE MAIN CATEGORY
            $mainCategory = Category::create([
                'category_name' => $validated['main_category_name'],
                'category_code' => $validated['main_category_code'],
                'parent_id' => null,
                'description' => $request->input('main_description'),
                'image_url' => $request->input('main_image_url'),
                'image_public_id' => null,
                'is_active' => $request->boolean('main_is_active'),
            ]);

            // CREATE SUB-CATEGORIES
            foreach ($validated['sub_categories'] as $subCategory) {

                $mainCategory->children()->create([
                    'category_name' => $subCategory['category_name'],
                    'category_code' => $subCategory['category_code'],
                    'description' => null,
                    'image_url' => null,
                    'image_public_id' => null,
                    'is_active' => $request->boolean('main_is_active'),
                ]);
            }
        });

        return redirect()
            ->route('categories.index')
            ->with('success', 'Main Category and Sub-Categories created successfully!');
    }


    // ==========================================
    // EDIT CATEGORY PAGE
    // ==========================================
/**
 * Show the category edit page.
 */
public function edit(Category $category)
{
    // Resolve the main category
    $mainCategory = $category->parent_id
        ? $category->parent
        : $category;

    if (!$mainCategory) {
        abort(404, 'Category not found.');
    }

    // Pass category variable for Blade compatibility
    $category = $mainCategory;

    // Load existing sub-categories
    $existingSubCategories = $mainCategory->children()
        ->orderBy('category_name')
        ->get();

    return view('categories.edit', compact(
        'category',
        'mainCategory',
        'existingSubCategories'
    ));
}
    
public function update(Request $request, Category $category)
{
    // Resolve Main Category
    $mainCategory = $category->parent_id
        ? $category->parent
        : $category;

    if (!$mainCategory) {
        abort(404);
    }

    // Validate Main Category
    $validated = $request->validate([
        'category_name' => 'required|string|max:255',

        'category_code' => [
            'required',
            'string',
            Rule::unique('categories', 'category_code')
                ->ignore($mainCategory->id),
        ],

        'main_description' => 'nullable|string',
        'main_image_url' => 'nullable|url|max:2048',
        'main_is_active' => 'required|boolean',

        'sub_categories' => 'nullable|array',
        'sub_categories.*.id' => 'nullable|integer',
        'sub_categories.*.category_name' => 'required|string|max:255',

        'sub_categories.*.category_code' => [
            'required',
            'string',
            'distinct',
        ],
    ]);

    $subCategories = $validated['sub_categories'] ?? [];

    // Check Main and Sub-Category Code Duplicates
    $submittedCodes = collect($subCategories)
        ->pluck('category_code')
        ->map(fn ($code) => strtolower(trim($code)));

    if ($submittedCodes->contains(
        strtolower(trim($validated['category_code']))
    )) {
        return back()
            ->withInput()
            ->withErrors([
                'category_code' => 'Main Category and Sub-Category codes must be different.',
            ]);
    }

    // Check Existing Sub-Category IDs and Duplicate Codes
    $submittedIds = [];

    foreach ($subCategories as $index => $subCategory) {

        $subId = $subCategory['id'] ?? null;

        if ($subId) {

            $belongsToMain = $mainCategory->children()
                ->where('id', $subId)
                ->exists();

            if (!$belongsToMain) {
                return back()
                    ->withInput()
                    ->withErrors([
                        "sub_categories.$index.id" => 'Invalid Sub-Category selected.',
                    ]);
            }

            $submittedIds[] = $subId;
        }

        $duplicateQuery = Category::where(
            'category_code',
            $subCategory['category_code']
        );

        if ($subId) {
            $duplicateQuery->where('id', '!=', $subId);
        }

        if ($duplicateQuery->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    "sub_categories.$index.category_code" =>
                        'This Sub-Category code is already in use.',
                ]);
        }
    }

    // Read checkbox status
    $isActive = $request->boolean('main_is_active');

    DB::transaction(function () use (
        $mainCategory,
        $validated,
        $subCategories,
        $submittedIds,
        $isActive,
        $request
    ) {

        // 1. Update Main Category
        $mainCategory->update([
            'category_name' => $validated['category_name'],
            'category_code' => $validated['category_code'],
            'parent_id' => null,
            'description' => $validated['main_description'] ?? null,
            'image_url' => $validated['main_image_url'] ?? null,
            'is_active' => $isActive,
        ]);

        // 2. Update or Create Sub-Categories
        foreach ($subCategories as $subCategory) {

            $subId = $subCategory['id'] ?? null;

            if ($subId) {

                $mainCategory->children()
                    ->where('id', $subId)
                    ->update([
                        'category_name' => $subCategory['category_name'],
                        'category_code' => $subCategory['category_code'],
                        'is_active' => $isActive,
                    ]);

            } else {

                $mainCategory->children()->create([
                    'category_name' => $subCategory['category_name'],
                    'category_code' => $subCategory['category_code'],
                    'description' => null,
                    'image_url' => null,
                    'image_public_id' => null,
                    'is_active' => $isActive,
                ]);
            }
        }

        // 3. Delete Removed Sub-Categories
        if ($request->input('sub_categories_submitted') === '1') {

            $deleteQuery = $mainCategory->children();

            if (!empty($submittedIds)) {
                $deleteQuery->whereNotIn('id', $submittedIds);
            }

            $deleteQuery->delete();
        }
    });

    return redirect()
        ->route('categories.index')
        ->with('success', 'Main Category and Sub-Categories updated successfully!');
}



    // ==========================================
    // DELETE CATEGORY
    // ==========================================

    public function destroy(Category $category)
    {
        // Prevent Deleting Main Category with Sub-Categories
        if ($category->children()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Please delete Sub-Categories before deleting this Main Category.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category deleted successfully!');
    }


    // ==========================================
    // ACTIVE / INACTIVE STATUS
    // ==========================================

    public function toggleStatus(Category $category)
    {
        $category->update([
            'is_active' => !$category->is_active,
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category status updated successfully!');
    }
}
