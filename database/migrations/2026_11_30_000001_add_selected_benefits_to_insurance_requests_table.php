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
        if (!Schema::hasColumn('insurance_requests', 'selected_benefits')) {
            Schema::table('insurance_requests', function (Blueprint $table) {
                $table->json('selected_benefits')->nullable()->after('insurance_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('insurance_requests', 'selected_benefits')) {
            Schema::table('insurance_requests', function (Blueprint $table) {
                $table->dropColumn('selected_benefits');
            });
        }
    }
};
