<?php

namespace App\Http\Controllers;

use App\Models\StockCount;
use App\Models\StockCountItem;
use App\Models\Inventory;
use App\Models\StockLedger;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class StockCountController extends Controller
{
    public function index()
    {
        $counts = StockCount::with('creator')
            ->withCount('items')
            ->latest()
            ->paginate(15);

        return view('stock_counts.index', compact('counts'));
    }

    public function create()
    {
        $inventory = Inventory::with('product')
            ->orderBy('id')
            ->get();

        return view('stock_counts.create', compact('inventory'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'count_date' => 'required|date',
            'notes' => 'nullable|string',
            'inventory_ids' => 'required|array|min:1',
            'inventory_ids.*' => 'required|exists:inventories,id',
        ]);

        DB::transaction(function () use ($validated) {

            $stockCount = StockCount::create([
                'count_number' => 'SC-' . now()->format('YmdHis'),
                'count_date' => $validated['count_date'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $inventoryItems = Inventory::whereIn(
                'id',
                $validated['inventory_ids']
            )->lockForUpdate()->get();

            foreach ($inventoryItems as $inventoryItem) {

                StockCountItem::create([
                    'stock_count_id' => $stockCount->id,
                    'inventory_id' => $inventoryItem->id,
                    'system_quantity' => $inventoryItem->quantity,
                    'physical_quantity' => 0,
                    'variance' => 0,
                ]);
            }
        });

        return redirect()
            ->route('stock-counts.index')
            ->with('success', 'Stock Count created successfully!');
    }

    public function show(StockCount $stockCount)
    {
        $stockCount->load([
            'items.inventory.product',
            'creator',
            'approver'
        ]);

        return view('stock_counts.show', compact('stockCount'));
    }

    public function updatePhysical(Request $request, StockCount $stockCount)
    {
        if ($stockCount->status !== 'pending') {
            return back()->with('error', 'Only pending stock counts can be updated.');
        }

        $request->validate([
            'items' => 'required|array',
            'items.*.physical_quantity' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request, $stockCount) {

            foreach ($request->items as $itemId => $data) {

                $item = StockCountItem::where('stock_count_id', $stockCount->id)
                    ->where('id', $itemId)
                    ->firstOrFail();

                $physical = (float) $data['physical_quantity'];

                $item->update([
                    'physical_quantity' => $physical,
                    'variance' => $physical - (float) $item->system_quantity,
                ]);
            }
        });

        return back()->with('success', 'Physical quantities saved successfully.');
    }

    public function approve(StockCount $stockCount)
    {
        $lowStockAlerts = [];

        DB::transaction(function () use ($stockCount, &$lowStockAlerts) {

            $stockCount = StockCount::whereKey($stockCount->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($stockCount->status !== 'pending') {
                throw new \Exception('This stock count is already processed.');
            }

            $items = StockCountItem::where('stock_count_id', $stockCount->id)
                ->lockForUpdate()
                ->get();

            foreach ($items as $item) {

                if ($item->physical_quantity === null) {
                    throw new \Exception('Please enter physical quantity for all items.');
                }

                $inventory = Inventory::whereKey($item->inventory_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $before = (float) $inventory->quantity;
                $physical = (float) $item->physical_quantity;
                $minimumStock = (float) $inventory->minimum_stock;
                $difference = $physical - $before;

                $inventory->update([
                    'quantity' => $physical,
                ]);

                StockLedger::create([
                    'inventory_id' => $inventory->id,
                    'transaction_type' => $difference >= 0
                        ? 'stock_count_in'
                        : 'stock_count_out',
                    'reference_type' => StockCount::class,
                    'reference_id' => $stockCount->id,
                    'reference_number' => $stockCount->count_number,
                    'quantity_in' => max($difference, 0),
                    'quantity_out' => abs(min($difference, 0)),
                    'before_quantity' => $before,
                    'after_quantity' => $physical,
                    'unit_cost' => $inventory->average_cost ?? 0,
                    'total_cost' => abs($difference) * ($inventory->average_cost ?? 0),
                    'notes' => 'Physical stock count adjustment',
                    'created_by' => auth()->id(),
                ]);

                $item->update([
                    'variance' => $difference,
                ]);

                // Alert only when stock crosses into low-stock level.
                if ($before > $minimumStock && $physical <= $minimumStock) {

                    $lowStockAlerts[] = [
                        'inventory_id' => $inventory->id,
                        'product_id' => $inventory->product_id,
                        'product_name' => $inventory->product?->product_name ?? 'Unknown Product',
                        'quantity' => $physical,
                        'minimum_stock' => $minimumStock,
                        'shop_id' => $inventory->shop_id,
                        'branch_id' => $inventory->branch_id,
                    ];
                }
            }

            $stockCount->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });

        // Send notifications after successful stock count approval.
        foreach ($lowStockAlerts as $alert) {

            $recipients = User::where('shop_id', $alert['shop_id'])
                ->where(function ($query) use ($alert) {

                    $query->where('role', 'main_admin')
                        ->orWhere(function ($branchQuery) use ($alert) {
                            $branchQuery->where('role', 'branch_admin')
                                ->where('branch_id', $alert['branch_id']);
                        });

                })
                ->get();

            Notification::send(
                $recipients,
                new SystemNotification(
                    'Low Stock Alert',
                    $alert['product_name'] . ' stock is low. Available quantity: ' . $alert['quantity'],
                    'low_stock',
                    route('inventory.index'),
                    $alert
                )
            );
        }

        return redirect()
            ->route('stock-counts.show', $stockCount)
            ->with('success', 'Stock count approved and inventory updated.');
    }

    public function reject(StockCount $stockCount)
    {
        if ($stockCount->status !== 'pending') {
            return back()->with('error', 'Only pending stock counts can be rejected.');
        }

        $stockCount->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
        ]);

        return redirect()
            ->route('stock-counts.index')
            ->with('success', 'Stock count rejected.');
    }
}
