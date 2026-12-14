<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReceiveLegacyPurchaseInvoices extends Command
{
    protected $signature = 'app:receive-legacy-purchases {invoiceIds*}';

    protected $description = 'Safely receive stock against legacy purchase invoices';

    public function handle(): int
    {
        $invoiceIds = array_map('intval', $this->argument('invoiceIds'));

        try {
            $received = DB::transaction(function () use ($invoiceIds) {
                $results = [];

                foreach ($invoiceIds as $invoiceId) {
                    $invoice = DB::table('purchase_invoices')
                        ->where('id', $invoiceId)
                        ->lockForUpdate()
                        ->first();

                    if (!$invoice) {
                        throw new RuntimeException(
                            "Purchase invoice {$invoiceId} not found."
                        );
                    }

                    if ($invoice->stock_received_at) {
                        throw new RuntimeException(
                            "Invoice {$invoice->invoice_number} is already received."
                        );
                    }

                    $existingLedger = DB::table('stock_ledgers')
                        ->where('reference_type', 'purchase_invoice')
                        ->where('reference_id', $invoiceId)
                        ->exists();

                    if ($existingLedger) {
                        throw new RuntimeException(
                            "Stock ledger already exists for {$invoice->invoice_number}."
                        );
                    }

                    $items = DB::table('purchase_invoice_items')
                        ->where('purchase_invoice_id', $invoiceId)
                        ->get();

                    if ($items->isEmpty()) {
                        throw new RuntimeException(
                            "No items found in {$invoice->invoice_number}."
                        );
                    }

                    $receivedQuantity = 0;

                    foreach ($items as $item) {
                        if (!$item->product_id || (float) $item->quantity <= 0) {
                            continue;
                        }

                        $inventory = DB::table('inventories')
                            ->where('product_id', $item->product_id)
                            ->where('shop_id', $invoice->shop_id)
                            ->where('branch_id', $invoice->branch_id)
                            ->whereNull('product_variant_id')
                            ->whereNull('product_batch_id')
                            ->lockForUpdate()
                            ->first();

                        if (!$inventory) {
                            throw new RuntimeException(
                                "Inventory missing for product ID {$item->product_id}."
                            );
                        }

                        $before = (float) $inventory->quantity;
                        $quantity = (float) $item->quantity;
                        $price = (float) $item->unit_price;
                        $after = $before + $quantity;

                        $oldValue = $before * (float) $inventory->average_cost;

                        $averageCost = $after > 0
                            ? ($oldValue + ($quantity * $price)) / $after
                            : $price;

                        DB::table('inventories')
                            ->where('id', $inventory->id)
                            ->update([
                                'quantity' => $after,
                                'average_cost' => $averageCost,
                                'last_purchase_price' => $price,
                                'updated_at' => now(),
                            ]);

                        DB::table('stock_ledgers')->insert([
                            'inventory_id' => $inventory->id,
                            'transaction_type' => 'purchase',
                            'reference_type' => 'purchase_invoice',
                            'reference_id' => $invoiceId,
                            'reference_number' => $invoice->invoice_number,
                            'quantity_in' => $quantity,
                            'quantity_out' => 0,
                            'before_quantity' => $before,
                            'after_quantity' => $after,
                            'unit_cost' => $price,
                            'total_cost' => $quantity * $price,
                            'notes' => 'Stock received against purchase invoice',
                            'created_by' => null,
                            'shop_id' => $invoice->shop_id,
                            'branch_id' => $invoice->branch_id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        $receivedQuantity += $quantity;
                    }

                    if ($receivedQuantity <= 0) {
                        throw new RuntimeException(
                            "No stock-linked products found in {$invoice->invoice_number}."
                        );
                    }

                    DB::table('purchase_invoices')
                        ->where('id', $invoiceId)
                        ->update([
                            'stock_received_at' => now(),
                            'updated_at' => now(),
                        ]);

                    $results[] = [
                        'invoice' => $invoice->invoice_number,
                        'quantity' => $receivedQuantity,
                    ];
                }

                return $results;
            });

            $this->info('Stock receiving completed successfully.');

            foreach ($received as $row) {
                $this->line(
                    $row['invoice'] . ' : ' . $row['quantity'] . ' units received'
                );
            }

            return self::SUCCESS;

        } catch (\Throwable $e) {
            $this->error($e->getMessage());
            $this->warn('Transaction rolled back. No partial stock receiving was saved.');

            return self::FAILURE;
        }
    }
}
