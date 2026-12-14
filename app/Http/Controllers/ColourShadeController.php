<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\ColourShade;
use App\Models\PaintFinish;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ColourShadeController extends Controller
{
    public function index(Request $request)
    {
        $query = ColourShade::with(['brand', 'paintFinish']);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('shade_code', 'like', "%{$search}%")
                  ->orWhere('shade_name', 'like', "%{$search}%")
                  ->orWhere('base_paint', 'like', "%{$search}%")
                  ->orWhereHas('brand', function ($brand) use ($search) {
$brand->where('brand_name', 'like', "%{$search}%");                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $shades = $query->latest()->paginate(10)->withQueryString();

        return view('colour-shades.index', compact('shades'));
    }

    public function create()
    {
        $brands = Brand::orderBy('brand_name')->get();
        $finishes = PaintFinish::where('is_active', true)
            ->orderBy('finish_name')
            ->get();

        return view('colour-shades.create', compact('brands', 'finishes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'shade_code' => 'required|string|max:50|unique:colour_shades,shade_code',
            'shade_name' => 'required|string|max:150',
            'brand_id' => 'required|exists:brands,id',
            'paint_finish_id' => 'required|exists:paint_finishes,id',
            'base_paint' => 'nullable|string|max:150',
            'compatible_tinters' => 'nullable',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'hex_color' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $validated['compatible_tinters'] = $this->prepareTinters(
            $request->input('compatible_tinters')
        );

        $validated['is_active'] = $request->boolean('is_active', true);

        ColourShade::create($validated);

        return redirect()->route('colour-shades.index')
            ->with('success', 'Colour shade created successfully.');
    }

    public function edit(ColourShade $colourShade)
    {
        $brands = Brand::orderBy('brand_name')->get();
        $finishes = PaintFinish::where('is_active', true)
            ->orderBy('finish_name')
            ->get();

        $shade = $colourShade;

        return view('colour-shades.edit', compact('shade', 'brands', 'finishes'));
    }

    public function update(Request $request, ColourShade $colourShade)
    {
        $validated = $request->validate([
            'shade_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('colour_shades', 'shade_code')->ignore($colourShade->id),
            ],
            'shade_name' => 'required|string|max:150',
            'brand_id' => 'required|exists:brands,id',
            'paint_finish_id' => 'required|exists:paint_finishes,id',
            'base_paint' => 'nullable|string|max:150',
            'compatible_tinters' => 'nullable',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'hex_color' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $validated['compatible_tinters'] = $this->prepareTinters(
            $request->input('compatible_tinters')
        );

        $validated['is_active'] = $request->boolean('is_active', false);

        $colourShade->update($validated);

        return redirect()->route('colour-shades.index')
            ->with('success', 'Colour shade updated successfully.');
    }

    public function destroy(ColourShade $colourShade)
    {
        $colourShade->delete();

        return redirect()->route('colour-shades.index')
            ->with('success', 'Colour shade deleted successfully.');
    }

    public function status(ColourShade $colourShade)
    {
        $colourShade->update([
            'is_active' => !$colourShade->is_active,
        ]);

        return redirect()->route('colour-shades.index')
            ->with('success', 'Colour shade status updated successfully.');
    }

    private function prepareTinters($tinters): ?array
    {
        if (is_string($tinters)) {
            $tinters = preg_split('/[,\\r\\n]+/', $tinters);
        }

        if (!is_array($tinters)) {
            return null;
        }

        $tinters = array_filter(array_map('trim', $tinters));

        return array_values(array_unique($tinters)) ?: null;
    }
}
