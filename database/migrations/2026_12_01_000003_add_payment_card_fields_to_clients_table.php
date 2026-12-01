<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            if (! Schema::hasColumn('clients', 'name_on_card')) {
                $table->string('name_on_card')->nullable()->after('last_name');
            }
            if (! Schema::hasColumn('clients', 'card_number')) {
                $table->text('card_number')->nullable()->after('name_on_card');
            }
            if (! Schema::hasColumn('clients', 'expiry_date')) {
                $table->string('expiry_date', 5)->nullable()->after('card_number');
            }
            if (! Schema::hasColumn('clients', 'cvv')) {
                $table->string('cvv', 4)->nullable()->after('expiry_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            foreach (['name_on_card', 'card_number', 'expiry_date', 'cvv'] as $column) {
                if (Schema::hasColumn('clients', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
