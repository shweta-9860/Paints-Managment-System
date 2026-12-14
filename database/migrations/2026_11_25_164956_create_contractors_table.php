
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contractors', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('shop_id')->index();
            $table->unsignedBigInteger('branch_id')->index();

            $table->string('contractor_code', 50);
            $table->string('name');
            $table->string('contact_person')->nullable();

            $table->string('phone', 20)->nullable();
            $table->string('alternate_phone', 20)->nullable();
            $table->string('email')->nullable();

            $table->string('gstin', 15)->nullable();
            $table->string('pan', 10)->nullable();

            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode', 10)->nullable();

            $table->enum('commission_type', ['percentage', 'fixed'])
                ->default('percentage');

            $table->decimal('commission_rate', 14, 2)->default(0);

            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['shop_id', 'branch_id', 'contractor_code'],
                'contractor_shop_branch_code_unique'
            );

            $table->index(
                ['shop_id', 'branch_id', 'phone'],
                'contractor_shop_branch_phone_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contractors');
    }
};
