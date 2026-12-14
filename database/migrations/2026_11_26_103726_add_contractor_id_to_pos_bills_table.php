<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pos_bills', function (Blueprint $table) {
            $table->foreignId('contractor_id')
                ->nullable()
                ->after('branch_id')
                ->constrained('contractors')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('pos_bills', function (Blueprint $table) {
            $table->dropForeign(['contractor_id']);
            $table->dropColumn('contractor_id');
        });
    }
};
