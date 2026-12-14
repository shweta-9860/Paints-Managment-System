<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscription_upgrade_requests', function (Blueprint $table) {
            $table->string('billing_cycle', 30)
                ->nullable()
                ->after('requested_plan_id');

            $table->decimal('amount', 12, 2)
                ->default(0)
                ->after('billing_cycle');

            $table->string('payment_method', 30)
                ->nullable()
                ->after('amount');

            $table->string('transaction_reference', 150)
                ->nullable()
                ->after('payment_method');

            $table->date('payment_date')
                ->nullable()
                ->after('transaction_reference');

            $table->string('payment_proof_path')
                ->nullable()
                ->after('payment_date');

            $table->text('payment_notes')
                ->nullable()
                ->after('payment_proof_path');

            $table->dateTime('submitted_at')
                ->nullable()
                ->after('payment_notes');
        });
    }

    public function down(): void
    {
        Schema::table('subscription_upgrade_requests', function (Blueprint $table) {
            $table->dropColumn([
                'billing_cycle',
                'amount',
                'payment_method',
                'transaction_reference',
                'payment_date',
                'payment_proof_path',
                'payment_notes',
                'submitted_at',
            ]);
        });
    }
};
