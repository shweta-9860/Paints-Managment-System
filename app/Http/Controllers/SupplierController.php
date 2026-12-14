<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('supplier_code', 'like', "%{$search}%")
                  ->orWhere('supplier_name', 'like', "%{$search}%")
                  ->orWhere('contact_person', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('gstin', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $suppliers = $query->latest()->paginate(15)->withQueryString();

        $totalSuppliers = Supplier::count();
        $activeSuppliers = Supplier::where('is_active', true)->count();
        $inactiveSuppliers = Supplier::where('is_active', false)->count();

        return view('suppliers.index', compact(
            'suppliers',
            'totalSuppliers',
            'activeSuppliers',
            'inactiveSuppliers'
        ));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_code' => [
                'required',
                'string',
                'max:50',
                'unique:suppliers,supplier_code'
            ],

            'supplier_name' => [
                'required',
                'string',
                'max:255'
            ],

            'contact_person' => [
                'nullable',
                'string',
                'max:255'
            ],

            // Indian Mobile Number Validation
            'phone' => [
                'nullable',
                'regex:/^[6-9][0-9]{9}$/'
            ],

            'alternate_phone' => [
                'nullable',
                'regex:/^[6-9][0-9]{9}$/'
            ],

            'email' => [
                'nullable',
                'email',
                'max:255'
            ],

            'gstin' => [
                'nullable',
                'string',
                'size:15',
                'unique:suppliers,gstin'
            ],

            'pan' => [
                'nullable',
                'string',
                'size:10'
            ],

            'address' => [
                'nullable',
                'string'
            ],

            'city' => [
                'nullable',
                'string',
                'max:100'
            ],

            'state' => [
                'nullable',
                'string',
                'max:100'
            ],

            'pincode' => [
                'nullable',
                'string',
                'max:10'
            ],

            'payment_terms_days' => [
                'required',
                'integer',
                'min:0',
                'max:365'
            ],

            'opening_balance' => [
                'required',
                'numeric',
                'min:0'
            ],

            'opening_balance_type' => [
                'required',
                Rule::in(['payable', 'advance'])
            ],

            'notes' => [
                'nullable',
                'string'
            ],

            'is_active' => [
                'required',
                'boolean'
            ],
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number starting with 6, 7, 8 or 9.',

            'alternate_phone.regex' => 'Please enter a valid 10-digit alternate mobile number starting with 6, 7, 8 or 9.',
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier)
    {
        return redirect()->route('suppliers.edit', $supplier);
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'supplier_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('suppliers', 'supplier_code')->ignore($supplier->id)
            ],

            'supplier_name' => [
                'required',
                'string',
                'max:255'
            ],

            'contact_person' => [
                'nullable',
                'string',
                'max:255'
            ],

            // Indian Mobile Number Validation
            'phone' => [
                'nullable',
                'regex:/^[6-9][0-9]{9}$/'
            ],

            'alternate_phone' => [
                'nullable',
                'regex:/^[6-9][0-9]{9}$/'
            ],

            'email' => [
                'nullable',
                'email',
                'max:255'
            ],

            'gstin' => [
                'nullable',
                'string',
                'size:15',
                Rule::unique('suppliers', 'gstin')->ignore($supplier->id)
            ],

            'pan' => [
                'nullable',
                'string',
                'size:10'
            ],

            'address' => [
                'nullable',
                'string'
            ],

            'city' => [
                'nullable',
                'string',
                'max:100'
            ],

            'state' => [
                'nullable',
                'string',
                'max:100'
            ],

            'pincode' => [
                'nullable',
                'string',
                'max:10'
            ],

            'payment_terms_days' => [
                'required',
                'integer',
                'min:0',
                'max:365'
            ],

            'opening_balance' => [
                'required',
                'numeric',
                'min:0'
            ],

            'opening_balance_type' => [
                'required',
                Rule::in(['payable', 'advance'])
            ],

            'notes' => [
                'nullable',
                'string'
            ],

            'is_active' => [
                'required',
                'boolean'
            ],
        ], [
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number starting with 6, 7, 8 or 9.',

            'alternate_phone.regex' => 'Please enter a valid 10-digit alternate mobile number starting with 6, 7, 8 or 9.',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully.');
    }
}
