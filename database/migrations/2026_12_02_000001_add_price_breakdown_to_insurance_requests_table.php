<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('insurance_requests', function (Blueprint $table) {
            foreach (['base_price', 'discount', 'vat', 'total'] as $column) {
                if (! Schema::hasColumn('insurance_requests', $column)) {
                    $table->decimal($column, 10, 2)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('insurance_requests', function (Blueprint $table) {
            foreach (['base_price', 'discount', 'vat', 'total'] as $column) {
                if (Schema::hasColumn('insurance_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
