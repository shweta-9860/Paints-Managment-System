<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_subscriptions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('shop_id')
                ->constrained('shops')
                ->cascadeOnDelete();

            $table->foreignId('subscription_plan_id')
                ->constrained('subscription_plans')
                ->restrictOnDelete();

            $table->string('billing_cycle', 30)->default('monthly');

            $table->decimal('amount', 10, 2)->default(0);

            $table->dateTime('starts_at');
            $table->dateTime('expires_at')->nullable();

            $table->string('status', 30)->default('trial');

            $table->boolean('is_trial')->default(false);

            $table->dateTime('trial_ends_at')->nullable();

            $table->dateTime('cancelled_at')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['shop_id', 'status']);
            $table->index('expires_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_subscriptions');
    }
};
