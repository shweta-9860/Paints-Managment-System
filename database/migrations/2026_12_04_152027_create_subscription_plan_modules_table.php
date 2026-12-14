<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_plan_modules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('subscription_plan_id')
                ->constrained('subscription_plans')
                ->cascadeOnDelete();

            $table->string('module_key', 100);

            $table->timestamps();

            $table->unique(
                ['subscription_plan_id', 'module_key'],
                'plan_module_unique'
            );

            $table->index('module_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_plan_modules');
    }
};
