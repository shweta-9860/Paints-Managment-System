<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_module_permissions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('module_key', 100);

            $table->timestamps();

            $table->unique(
                ['user_id', 'module_key'],
                'user_module_permissions_user_module_unique'
            );

            $table->index('module_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_module_permissions');
    }
};
