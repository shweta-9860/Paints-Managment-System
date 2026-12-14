
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pos_bills', function (Blueprint $table) {
            $table->string('billing_type', 20)
                ->default('gst')
                ->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('pos_bills', function (Blueprint $table) {
            $table->dropColumn('billing_type');
        });
    }
};
