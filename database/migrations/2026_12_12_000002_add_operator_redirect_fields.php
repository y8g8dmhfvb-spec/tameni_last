<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Operator redirect: the dashboard can send a customer to an exact step page.
 *
 * clients.redirect_step   pending target, cleared when the customer opens that page.
 *                         The new state reaches the customer's page over Reverb
 *                         (ClientStateChanged on private `customer.{id}`).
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
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (Schema::hasColumn('clients', 'redirect_step')) {
                $table->dropColumn('redirect_step');
            }
        });
    }
};
