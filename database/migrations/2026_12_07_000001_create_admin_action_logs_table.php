<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('admin_action_logs')) {
            Schema::create('admin_action_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('admin_id')->nullable()->index();
                $table->unsignedBigInteger('user_id')->nullable()->index();
                $table->string('actor_type', 50)->nullable();
                $table->string('actor_email', 191)->nullable();
                $table->string('action', 100)->index();
                $table->unsignedBigInteger('visitor_session_id')->nullable()->index();
                $table->unsignedBigInteger('insurance_request_id')->nullable()->index();
                $table->string('status', 30)->default('success')->index();
                $table->json('details')->nullable();
                $table->string('ip', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('admin_action_logs', function (Blueprint $table) {
                if (!Schema::hasColumn('admin_action_logs', 'user_id')) {
                    $table->unsignedBigInteger('user_id')->nullable()->index()->after('admin_id');
                }
                if (!Schema::hasColumn('admin_action_logs', 'actor_type')) {
                    $table->string('actor_type', 50)->nullable()->after('user_id');
                }
                if (!Schema::hasColumn('admin_action_logs', 'actor_email')) {
                    $table->string('actor_email', 191)->nullable()->after('actor_type');
                }
                if (!Schema::hasColumn('admin_action_logs', 'status')) {
                    $table->string('status', 30)->default('success')->index()->after('insurance_request_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Non-destructive rollback or drop if needed
        Schema::dropIfExists('admin_action_logs');
    }
};
