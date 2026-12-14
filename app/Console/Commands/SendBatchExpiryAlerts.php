<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\ProductBatch;
use App\Models\User;
use App\Notifications\SystemNotification;
use Illuminate\Console\Command;

class SendBatchExpiryAlerts extends Command
{
    protected $signature = 'batches:expiry-urgent';

    protected $description = 'Send urgent notifications for batches expiring in 7 days';

    public function handle(): int
    {
        $targetDate = now('Asia/Kolkata')
            ->addDays(7)
            ->toDateString();

        $sentCount = 0;

        $batches = ProductBatch::with('product')
            ->where('status', true)
            ->where('available_quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', $targetDate)
            ->whereNotNull('shop_id')
            ->whereNotNull('branch_id')
            ->get();

        foreach ($batches as $batch) {

            $branch = Branch::where('id', $batch->branch_id)
                ->where('shop_id', $batch->shop_id)
                ->where('is_active', true)
                ->first();

            if (!$branch) {
                continue;
            }

            $users = User::where('shop_id', $batch->shop_id)
                ->where('is_active', true)
                ->where(function ($query) use ($batch, $branch) {

                    $query->where(function ($q) use ($batch) {
                        $q->where('role', 'branch_admin')
                            ->where('branch_id', $batch->branch_id);
                    });

                    if ($branch->is_main) {
                        $query->orWhere('role', 'main_admin');
                    }
                })
                ->get();

            $productName = $batch->product?->product_name ?? 'Unknown Product';

            $expiryDate = $batch->expiry_date->format('d-m-Y');

            foreach ($users as $user) {

                // Prevent duplicate notifications for the same batch.
                $alreadySent = $user->notifications()
                    ->where('type', SystemNotification::class)
                    ->where('data->type', 'batch_expiry_urgent')
                    ->where('data->data->batch_id', (int) $batch->id)
                    ->where('data->data->alert_key', '7_days')
                    ->exists();

                if ($alreadySent) {
                    continue;
                }

                $message = "{$productName} (Batch: {$batch->batch_number}) "
                    . "will expire on {$expiryDate}. Only 7 days remaining.";

                $user->notify(new SystemNotification(
                    'Urgent Batch Expiry Alert',
                    $message,
                    'batch_expiry_urgent',
                    route('product-batches.index'),
                    [
                        'batch_id' => $batch->id,
                        'batch_number' => $batch->batch_number,
                        'product_id' => $batch->product_id,
                        'product_name' => $productName,
                        'branch_id' => $batch->branch_id,
                        'expiry_date' => $expiryDate,
                        'days_remaining' => 7,
                        'alert_key' => '7_days',
                    ]
                ));

                $sentCount++;
            }
        }

        $this->info("Urgent batch expiry notifications sent: {$sentCount}");

        return self::SUCCESS;
    }
}
