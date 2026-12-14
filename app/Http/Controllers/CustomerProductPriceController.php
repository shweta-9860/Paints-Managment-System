<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\CustomerProductPrice;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerProductPriceController extends Controller
{
    public function index(Customer $customer)
    {
        $prices = $customer->productPrices()
            ->with('product')
            ->latest()
            ->paginate(10);

        return view('customers.pricing.index', compact(
            'customer',
            'prices'
        ));
    }

   public function create(Customer $customer)
{
    $products = Product::orderBy('product_name')->get();

    return view('customers.pricing.create', compact('customer', 'products'));
}

    public function store(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'exists:products,id',
                Rule::unique('customer_product_prices', 'product_id')
                    ->where('customer_id', $customer->id),
            ],
            'custom_price' => 'required|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'status' => 'nullable|boolean',
        ]);

        $validated['customer_id'] = $customer->id;
        $validated['discount_percentage'] =
            $validated['discount_percentage'] ?? 0;
        $validated['status'] = $request->boolean('status', true);

        CustomerProductPrice::create($validated);

        return redirect()
            ->route('customers.pricing.index', $customer->id)
            ->with('success', 'Customer product price created successfully.');
    }

   public function edit(Customer $customer, CustomerProductPrice $price)
{
    abort_if($price->customer_id !== $customer->id, 404);

    $products = Product::orderBy('product_name')->get();

    return view('customers.pricing.edit', compact('customer', 'price', 'products'));
}

    public function update(Request $request, Customer $customer, CustomerProductPrice $price)
    {
        abort_if($price->customer_id !== $customer->id, 404);

        $validated = $request->validate([
            'product_id' => [
                'required',
                'exists:products,id',
                Rule::unique('customer_product_prices', 'product_id')
                    ->where('customer_id', $customer->id)
                    ->ignore($price->id),
            ],
            'custom_price' => 'required|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'status' => 'nullable|boolean',
        ]);

        $validated['discount_percentage'] =
            $validated['discount_percentage'] ?? 0;
        $validated['status'] = $request->boolean('status', true);

        $price->update($validated);

        return redirect()
            ->route('customers.pricing.index', $customer->id)
            ->with('success', 'Customer product price updated successfully.');
    }

    public function destroy(Customer $customer, CustomerProductPrice $price)
    {
        abort_if($price->customer_id !== $customer->id, 404);

        $price->delete();

        return redirect()
            ->route('customers.pricing.index', $customer->id)
            ->with('success', 'Customer product price deleted successfully.');
    }
}
