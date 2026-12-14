<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('super_admin_backups', function (Blueprint $table) {
            $table->id();

            // Backup scope
            $table->string('scope_type', 30);
            $table->unsignedBigInteger('scope_id')->nullable();
            $table->string('scope_label')->nullable();

            // Backup file details
            $table->string('file_name')->nullable();
            $table->string('file_path')->nullable();
            $table->string('disk')->default('local');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('checksum', 64)->nullable();

            // Backup execution details
            $table->string('status', 30)->default('pending');
            $table->json('metadata')->nullable();
            $table->text('error_message')->nullable();

            // Super Admin audit information
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('created_by_name')->nullable();

            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index(['scope_type', 'scope_id']);
            $table->index('status');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('super_admin_backups');
    }
};
