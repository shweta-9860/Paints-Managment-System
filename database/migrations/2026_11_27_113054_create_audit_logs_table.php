<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // Shop and branch isolation
            $table->unsignedBigInteger('shop_id')->index();
            $table->unsignedBigInteger('branch_id')->nullable()->index();

            // User information
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('user_name')->nullable();

            // Audit event information
            $table->string('module', 100)->index();
            $table->string('action', 50)->index();

            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();

            $table->text('description')->nullable();

            // Old and new values
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();

            // Request information
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamp('created_at')->useCurrent();

            // Search indexes
            $table->index(
                ['shop_id', 'branch_id', 'created_at'],
                'audit_logs_shop_branch_date_idx'
            );

            $table->index(
                ['module', 'action', 'created_at'],
                'audit_logs_module_action_date_idx'
            );

            $table->index(
                ['auditable_type', 'auditable_id'],
                'audit_logs_auditable_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
