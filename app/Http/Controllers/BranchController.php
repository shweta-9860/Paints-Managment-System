<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    private function authorizeMainAdmin(): void
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->role === 'main_admin',
            403,
            'Only Main Admin can manage branches.'
        );
    }

    public function index()
    {
        $this->authorizeMainAdmin();

        $shopId = auth()->user()->shop_id;

        $branches = Branch::where('shop_id', $shopId)
            ->latest()
            ->paginate(10);

        $totalBranches = Branch::where('shop_id', $shopId)->count();

        $activeBranches = Branch::where('shop_id', $shopId)
            ->where('is_active', true)
            ->count();

        $inactiveBranches = Branch::where('shop_id', $shopId)
            ->where('is_active', false)
            ->count();

        return view('branches.index', compact(
            'branches',
            'totalBranches',
            'activeBranches',
            'inactiveBranches'
        ));
    }

    public function create()
    {
        $this->authorizeMainAdmin();

        return view('branches.create');
    }

    public function store(Request $request)
    {
        $this->authorizeMainAdmin();

        $shopId = auth()->user()->shop_id;

        $validated = $request->validate([
            'branch_name' => 'required|string|max:255',
            'branch_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('branches', 'branch_code')
                    ->where('shop_id', $shopId),
            ],
            'phone' => 'nullable|digits:10',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|digits:6',
        ]);

        $validated['shop_id'] = $shopId;
        $validated['is_main'] = false;
        $validated['is_active'] = true;

        Branch::create($validated);

        return redirect()
            ->route('branches.index')
            ->with('success', 'Branch created successfully.');
    }

    public function edit(Branch $branch)
    {
        $this->authorizeMainAdmin();

        abort_unless(
            $branch->shop_id === auth()->user()->shop_id,
            404
        );

        return view('branches.edit', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $this->authorizeMainAdmin();

        abort_unless(
            $branch->shop_id === auth()->user()->shop_id,
            404
        );

        $validated = $request->validate([
            'branch_name' => 'required|string|max:255',
            'branch_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('branches', 'branch_code')
                    ->where('shop_id', auth()->user()->shop_id)
                    ->ignore($branch->id),
            ],
            'phone' => 'nullable|digits:10',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|digits:6',
        ]);

        $branch->update($validated);

        return redirect()
            ->route('branches.index')
            ->with('success', 'Branch updated successfully.');
    }

    public function toggleStatus(Branch $branch)
    {
        $this->authorizeMainAdmin();

        abort_unless(
            $branch->shop_id === auth()->user()->shop_id,
            404
        );

        if ($branch->is_main) {
            return back()->with(
                'error',
                'Main Branch status cannot be changed.'
            );
        }

        $branch->update([
            'is_active' => !$branch->is_active,
        ]);

        return back()->with(
            'success',
            'Branch status updated successfully.'
        );
    }
}
