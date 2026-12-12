<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Operator redirect: the dashboard can send a customer to an exact step page.
 *
 * clients.redirect_step          pending target, cleared when the customer opens that page
 * client_decisions.target_step   the target of a redirect decision, so the SSE stream can send the URL
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (!Schema::hasColumn('clients', 'redirect_step')) {
                $table->unsignedSmallInteger('redirect_step')->nullable();
            }
        });

        Schema::table('client_decisions', function (Blueprint $table) {
            if (!Schema::hasColumn('client_decisions', 'target_step')) {
                $table->unsignedSmallInteger('target_step')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('client_decisions', function (Blueprint $table) {
            if (Schema::hasColumn('client_decisions', 'target_step')) {
                $table->dropColumn('target_step');
            }
        });

        Schema::table('clients', function (Blueprint $table) {
            if (Schema::hasColumn('clients', 'redirect_step')) {
                $table->dropColumn('redirect_step');
            }
        });
    }
};
