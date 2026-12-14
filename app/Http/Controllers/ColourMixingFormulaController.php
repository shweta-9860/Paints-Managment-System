<?php

namespace App\Http\Controllers;

use App\Models\ColourMixingFormula;
use App\Models\ColourMixingFormulaItem;
use App\Models\ColourShade;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ColourMixingFormulaController extends Controller
{
    public function index()
    {
        $formulas = ColourMixingFormula::with([
            'colourShade',
            'baseProduct',
            'baseVariant',
            'items.tinterProduct',
            'items.tinterVariant',
        ])->latest()->paginate(10);

        return view('colour-mixing-formulas.index', compact('formulas'));
    }

    public function create()
    {
        $shades = ColourShade::where('is_active', true)
            ->orderBy('shade_name')
            ->get();

        $products = Product::orderBy('product_name')->get();

        $variants = ProductVariant::where('status', true)
            ->orderBy('size')
            ->get();

        return view('colour-mixing-formulas.create', compact(
            'shades',
            'products',
            'variants'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'formula_code' => 'required|string|max:50|unique:colour_mixing_formulas,formula_code',
            'colour_shade_id' => 'required|exists:colour_shades,id',
            'base_product_id' => 'required|exists:products,id',
            'base_product_variant_id' => 'nullable|exists:product_variants,id',
            'pack_size' => 'required|string|max:50',
            'base_quantity' => 'required|numeric|gt:0',
            'base_unit' => 'required|string|max:20',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',

            'tinters' => 'required|array|min:1',
            'tinters.*.product_id' => 'required|exists:products,id',
            'tinters.*.variant_id' => 'nullable|exists:product_variants,id',
            'tinters.*.quantity' => 'required|numeric|gt:0',
            'tinters.*.unit' => 'required|string|max:20',
        ]);

        DB::transaction(function () use ($validated) {
            $formula = ColourMixingFormula::create([
                'formula_code' => $validated['formula_code'],
                'colour_shade_id' => $validated['colour_shade_id'],
                'base_product_id' => $validated['base_product_id'],
                'base_product_variant_id' => $validated['base_product_variant_id'] ?? null,
                'pack_size' => $validated['pack_size'],
                'base_quantity' => $validated['base_quantity'],
                'base_unit' => $validated['base_unit'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
            ]);

            foreach ($validated['tinters'] as $tinter) {
                $formula->items()->create([
                    'tinter_product_id' => $tinter['product_id'],
                    'tinter_variant_id' => $tinter['variant_id'] ?? null,
                    'quantity' => $tinter['quantity'],
                    'unit' => $tinter['unit'],
                ]);
            }
        });

        return redirect()
            ->route('colour-mixing-formulas.index')
            ->with('success', 'Colour mixing formula created successfully.');
    }

    public function edit(ColourMixingFormula $colourMixingFormula)
    {
        $colourMixingFormula->load('items');

        $shades = ColourShade::orderBy('shade_name')->get();
        $products = Product::orderBy('product_name')->get();
        $variants = ProductVariant::where('status', true)->orderBy('size')->get();

        return view('colour-mixing-formulas.edit', compact(
            'colourMixingFormula',
            'shades',
            'products',
            'variants'
        ));
    }

    public function update(Request $request, ColourMixingFormula $colourMixingFormula)
    {
        $validated = $request->validate([
            'formula_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('colour_mixing_formulas', 'formula_code')
                    ->ignore($colourMixingFormula->id),
            ],
            'colour_shade_id' => 'required|exists:colour_shades,id',
            'base_product_id' => 'required|exists:products,id',
            'base_product_variant_id' => 'nullable|exists:product_variants,id',
            'pack_size' => 'required|string|max:50',
            'base_quantity' => 'required|numeric|gt:0',
            'base_unit' => 'required|string|max:20',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',

            'tinters' => 'required|array|min:1',
            'tinters.*.product_id' => 'required|exists:products,id',
            'tinters.*.variant_id' => 'nullable|exists:product_variants,id',
            'tinters.*.quantity' => 'required|numeric|gt:0',
            'tinters.*.unit' => 'required|string|max:20',
        ]);

        DB::transaction(function () use ($validated, $colourMixingFormula) {
            $colourMixingFormula->update([
                'formula_code' => $validated['formula_code'],
                'colour_shade_id' => $validated['colour_shade_id'],
                'base_product_id' => $validated['base_product_id'],
                'base_product_variant_id' => $validated['base_product_variant_id'] ?? null,
                'pack_size' => $validated['pack_size'],
                'base_quantity' => $validated['base_quantity'],
                'base_unit' => $validated['base_unit'],
                'description' => $validated['description'] ?? null,
                'is_active' => $validated['is_active'] ?? false,
            ]);

            $colourMixingFormula->items()->delete();

            foreach ($validated['tinters'] as $tinter) {
                $colourMixingFormula->items()->create([
                    'tinter_product_id' => $tinter['product_id'],
                    'tinter_variant_id' => $tinter['variant_id'] ?? null,
                    'quantity' => $tinter['quantity'],
                    'unit' => $tinter['unit'],
                ]);
            }
        });

        return redirect()
            ->route('colour-mixing-formulas.index')
            ->with('success', 'Colour mixing formula updated successfully.');
    }

    public function destroy(ColourMixingFormula $colourMixingFormula)
    {
        $colourMixingFormula->delete();

        return redirect()
            ->route('colour-mixing-formulas.index')
            ->with('success', 'Colour mixing formula deleted successfully.');
    }
}
