<?php

namespace App\Http\Controllers;

use App\Models\PaintFinish;
use Illuminate\Http\Request;

class PaintFinishController extends Controller
{
    public function index(Request $request)
    {
        $finishes = PaintFinish::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('finish_name', 'like', "%{$search}%")
                      ->orWhere('finish_code', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('is_active', $request->status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('paint-finishes.index', compact('finishes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'finish_name' => 'required|string|max:100|unique:paint_finishes,finish_name',
            'finish_code' => 'nullable|string|max:30|unique:paint_finishes,finish_code',
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        PaintFinish::create($validated);

        return redirect()->route('paint-finishes.index')
            ->with('success', 'Paint finish added successfully.');
    }
public function create()
{
    return view('paint-finishes.create');
}
public function edit(PaintFinish $paintFinish)
{
    return view('paint-finishes.edit', compact('paintFinish'));
}
    public function update(Request $request, PaintFinish $paintFinish)
    {
        $validated = $request->validate([
            'finish_name' => 'required|string|max:100|unique:paint_finishes,finish_name,' . $paintFinish->id,
            'finish_code' => 'nullable|string|max:30|unique:paint_finishes,finish_code,' . $paintFinish->id,
            'description' => 'nullable|string',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $paintFinish->update($validated);

        return redirect()->route('paint-finishes.index')
            ->with('success', 'Paint finish updated successfully.');
    }

    public function destroy(PaintFinish $paintFinish)
    {
        $paintFinish->delete();

        return redirect()->route('paint-finishes.index')
            ->with('success', 'Paint finish deleted successfully.');
    }

    public function toggleStatus(PaintFinish $paintFinish)
    {
        $paintFinish->update([
            'is_active' => !$paintFinish->is_active,
        ]);

        return redirect()->route('paint-finishes.index')
            ->with('success', 'Paint finish status updated successfully.');
    }
}
