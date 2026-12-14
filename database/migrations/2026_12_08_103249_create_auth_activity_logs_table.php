<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auth_activity_logs', function (Blueprint $table) {
            $table->id();

            // User information
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('user_name')->nullable();
            $table->string('role', 50)->nullable();
            $table->string('guard', 50)->default('web')->index();

            // Authentication event
            $table->string('event_type', 50)->index();
            $table->string('status', 30)->default('success')->index();

            // Session and device information
            $table->string('session_id', 255)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Login and logout tracking
            $table->timestamp('login_at')->nullable()->index();
            $table->timestamp('logout_at')->nullable();
            $table->unsignedBigInteger('duration_seconds')->nullable();

            // Failure information
            $table->string('failure_reason')->nullable();

            // Additional information
            $table->json('metadata')->nullable();

            $table->timestamps();

            // Useful indexes
            $table->index(['user_id', 'event_type', 'created_at']);
            $table->index(['guard', 'event_type', 'created_at']);
            $table->index(['session_id', 'event_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auth_activity_logs');
    }
};
