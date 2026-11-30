<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('insurance_requests', 'serial_number')) {
            Schema::table('insurance_requests', function (Blueprint $table) {
                $table->string('serial_number', 10)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('insurance_requests', 'serial_number')) {
            Schema::table('insurance_requests', function (Blueprint $table) {
                $table->dropColumn('serial_number');
            });
        }
    }
};
