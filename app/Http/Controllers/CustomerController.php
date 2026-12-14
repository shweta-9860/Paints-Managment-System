<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use App\Models\Branch;
use App\Notifications\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('customer_code', 'like', "%{$search}%")
                    ->orWhere('gstin', 'like', "%{$search}%");
            });
        }

        if ($request->filled('customer_type')) {
            $query->where('customer_type', $request->customer_type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        $totalCustomers = Customer::count();
        $activeCustomers = Customer::where('status', true)->count();
        $inactiveCustomers = Customer::where('status', false)->count();

        return view('customers.index', compact(
            'customers',
            'totalCustomers',
            'activeCustomers',
            'inactiveCustomers'
        ));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        
        // GSTIN automatically convert to uppercase
        $request->merge([
            'gstin' => $request->filled('gstin')
                ? strtoupper(trim($request->gstin))
                : null,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'customer_type' => 'required|in:Retail,Contractor,Dealer',
            'phone' => 'nullable|string|max:10',
            'alternate_phone' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',

            'gstin' => [
                'nullable',
                'string',
                'size:15',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][A-Z0-9][Z][A-Z0-9]$/',
                'unique:customers,gstin',
            ],

            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:10',
            'credit_limit' => 'nullable|numeric|min:0',
            'opening_balance' => 'nullable|numeric',
            'status' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ]);

        $validated['customer_code'] = 'CUS-' . strtoupper(uniqid());
        $validated['status'] = $request->boolean('status', true);
        $validated['credit_limit'] = $validated['credit_limit'] ?? 0;
        $validated['opening_balance'] = $validated['opening_balance'] ?? 0;

        $customer = Customer::create($validated);

        // Notify all users when a new customer is created
        Notification::send(
            User::all(),
            new SystemNotification(
                'New Customer Created',
                $customer->name . ' has been added to the customer list.',
                'customer_created',
                null,
                [
                    'customer_id' => $customer->id,
                    'customer_name' => $customer->name,
                    'customer_code' => $customer->customer_code,
                    'phone' => $customer->phone,
                ]
            )
        );

        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->merge([
            'gstin' => $request->filled('gstin')
                ? strtoupper(trim($request->gstin))
                : null,
        ]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'customer_type' => 'required|in:Retail,Contractor,Dealer',
            'phone' => 'required|string|max:10',
            'alternate_phone' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',

            'discount_percentage' => 'nullable|numeric|min:0|max:100',

            'gstin' => [
                'nullable',
                'string',
                'size:15',
                'regex:/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][A-Z0-9][Z][A-Z0-9]$/',
                Rule::unique('customers', 'gstin')->ignore($customer->id),
            ],

            'address' => 'nullable|string|max:1000',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'pincode' => 'nullable|string|max:10',
            'credit_limit' => 'required|numeric|min:0',
            'opening_balance' => 'nullable|numeric',
            'status' => 'required|boolean',
            'notes' => 'nullable|string|max:2000',
        ]);

        $validated['gstin'] = !empty($validated['gstin'])
            ? strtoupper($validated['gstin'])
            : null;

        $validated['discount_percentage'] =
            $validated['discount_percentage'] ?? 0;

        $customer->update($validated);

        return redirect()
            ->route('customers.show', $customer->id)
            ->with('success', 'Customer updated successfully!');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
