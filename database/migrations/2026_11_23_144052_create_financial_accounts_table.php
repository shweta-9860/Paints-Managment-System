
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_accounts', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('shop_id')->index();
            $table->unsignedBigInteger('branch_id')->index();

            $table->string('account_name', 100);
            $table->enum('account_type', [
                'cash',
                'bank',
                'upi'
            ]);

            $table->string('account_number', 50)->nullable();
            $table->string('bank_name', 100)->nullable();
            $table->string('upi_id', 100)->nullable();

            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->decimal('current_balance', 14, 2)->default(0);

            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->index(
                ['shop_id', 'branch_id', 'account_type'],
                'financial_accounts_shop_branch_type_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_accounts');
    }
};
