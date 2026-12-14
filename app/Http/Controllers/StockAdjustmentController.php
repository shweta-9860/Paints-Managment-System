<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\StockAdjustment;
use App\Models\StockLedger;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class StockAdjustmentController extends Controller
{
    public function index()
    {
        $adjustments = StockAdjustment::with([
            'inventory.product',
            'creator',
            'approver'
        ])->latest()->paginate(15);

        $pending = StockAdjustment::where('status', 'pending')->count();
        $approved = StockAdjustment::where('status', 'approved')->count();
        $rejected = StockAdjustment::where('status', 'rejected')->count();

        return view('stock_adjustments.index', compact(
            'adjustments',
            'pending',
            'approved',
            'rejected'
        ));
    }

    public function create()
    {
        $inventories = Inventory::with('product')
            ->orderBy('product_id')
            ->get();

        return view('stock_adjustments.create', compact('inventories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'inventory_id' => 'required|exists:inventories,id',
            'adjustment_type' => 'required|in:increase,decrease',
            'quantity' => 'required|numeric|min:0.001',
            'unit_cost' => 'required|numeric|min:0',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        StockAdjustment::create([
            'inventory_id' => $request->inventory_id,
            'adjustment_type' => $request->adjustment_type,
            'quantity' => $request->quantity,
            'unit_cost' => $request->unit_cost,
            'total_cost' => $request->quantity * $request->unit_cost,
            'reason' => $request->reason,
            'notes' => $request->notes,
            'status' => 'pending',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('stock-adjustments.index')
            ->with('success', 'Stock adjustment submitted for approval.');
    }

    public function approve(StockAdjustment $adjustment)
    {
        if ($adjustment->status !== 'pending') {
            return back()->with('error', 'This adjustment is already processed.');
        }

        $stockAlert = null;

        DB::transaction(function () use ($adjustment, &$stockAlert) {

            $adjustment = StockAdjustment::whereKey($adjustment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($adjustment->status !== 'pending') {
                throw new \RuntimeException('Adjustment already processed.');
            }

            $inventory = Inventory::with('product')
                ->whereKey($adjustment->inventory_id)
                ->lockForUpdate()
                ->firstOrFail();

            $before = (float) $inventory->quantity;
            $qty = (float) $adjustment->quantity;
            $minimumStock = (float) $inventory->minimum_stock;

            if ($adjustment->adjustment_type === 'increase') {

                $after = $before + $qty;
                $quantityIn = $qty;
                $quantityOut = 0;
                $transactionType = 'adjustment_in';

            } else {

                if ($qty > $before) {
                    throw new \RuntimeException(
                        'Insufficient stock. Available stock: '.$before
                    );
                }

                $after = $before - $qty;
                $quantityIn = 0;
                $quantityOut = $qty;
                $transactionType = 'adjustment_out';
            }

            $inventory->quantity = $after;

            if ($adjustment->adjustment_type === 'increase') {

                $oldValue = $before * (float) $inventory->average_cost;
                $newValue = $qty * (float) $adjustment->unit_cost;

                $inventory->average_cost = $after > 0
                    ? ($oldValue + $newValue) / $after
                    : 0;

                $inventory->last_purchase_price = $adjustment->unit_cost;
            }

            $inventory->save();

            StockLedger::create([
                'inventory_id' => $inventory->id,
                'transaction_type' => $transactionType,
                'reference_type' => StockAdjustment::class,
                'reference_id' => $adjustment->id,
                'reference_number' => 'ADJ-'.$adjustment->id,
                'quantity_in' => $quantityIn,
                'quantity_out' => $quantityOut,
                'before_quantity' => $before,
                'after_quantity' => $after,
                'unit_cost' => $adjustment->unit_cost,
                'total_cost' => $qty * (float) $adjustment->unit_cost,
                'notes' => $adjustment->reason.' - '.$adjustment->notes,
                'created_by' => auth()->id(),
            ]);

            $adjustment->status = 'approved';
            $adjustment->approved_by = auth()->id();
            $adjustment->save();

            // Out of Stock has priority over Low Stock.
            if ($before > 0 && $after <= 0) {

                $stockAlert = [
                    'title' => 'Out of Stock Alert',
                    'message' => ($inventory->product?->product_name ?? 'Unknown Product')
                        .' is out of stock.',
                    'type' => 'out_of_stock',
                    'inventory_id' => $inventory->id,
                    'product_id' => $inventory->product_id,
                    'product_name' => $inventory->product?->product_name ?? 'Unknown Product',
                    'quantity' => $after,
                    'minimum_stock' => $minimumStock,
                    'shop_id' => $inventory->shop_id,
                    'branch_id' => $inventory->branch_id,
                ];

            } elseif ($before > $minimumStock && $after > 0 && $after <= $minimumStock) {

                $stockAlert = [
                    'title' => 'Low Stock Alert',
                    'message' => ($inventory->product?->product_name ?? 'Unknown Product')
                        .' stock is low. Available quantity: '.$after,
                    'type' => 'low_stock',
                    'inventory_id' => $inventory->id,
                    'product_id' => $inventory->product_id,
                    'product_name' => $inventory->product?->product_name ?? 'Unknown Product',
                    'quantity' => $after,
                    'minimum_stock' => $minimumStock,
                    'shop_id' => $inventory->shop_id,
                    'branch_id' => $inventory->branch_id,
                ];
            }
        });

        // Send notification only after the database transaction succeeds.
        if ($stockAlert) {

            $recipientsQuery = User::where('shop_id', $stockAlert['shop_id'])
                ->where('is_active', true);

            if ($stockAlert['branch_id']) {

                // Only users belonging to this branch.
                $recipientsQuery->where('branch_id', $stockAlert['branch_id'])
                    ->where('role', 'branch_admin');

            } else {

                // Main branch notifications only go to Main Admin.
                $recipientsQuery->where('role', 'main_admin')
                    ->whereNull('branch_id');
            }

            $recipients = $recipientsQuery->get();

            if ($recipients->isNotEmpty()) {
                Notification::send(
                    $recipients,
                    new SystemNotification(
                        $stockAlert['title'],
                        $stockAlert['message'],
                        $stockAlert['type'],
                        route('inventory.index'),
                        $stockAlert
                    )
                );
            }
        }

        return back()->with('success', 'Adjustment approved and stock updated.');
    }

    public function reject(StockAdjustment $adjustment)
    {
        if ($adjustment->status !== 'pending') {
            return back()->with('error', 'Only pending adjustments can be rejected.');
        }

        $adjustment->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
        ]);

        return back()->with('success', 'Adjustment rejected.');
    }
}
