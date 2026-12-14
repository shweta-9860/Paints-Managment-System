
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {

            $table->string('customer_code')->nullable()->unique();
            $table->enum('customer_type', ['Retail', 'Contractor', 'Dealer'])
                  ->default('Retail');

            $table->string('alternate_phone', 15)->nullable();
            $table->string('gstin', 15)->nullable()->unique();

            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode', 10)->nullable();

            $table->decimal('credit_limit', 12, 2)->default(0);

            $table->boolean('status')->default(true);
            $table->text('notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['customer_code']);
            $table->dropUnique(['gstin']);

            $table->dropColumn([
                'customer_code',
                'customer_type',
                'alternate_phone',
                'gstin',
                'city',
                'state',
                'pincode',
                'credit_limit',
                'status',
                'notes',
            ]);
        });
    }
};
