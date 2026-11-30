<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('payments', 'insurance_request_id')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table): void {
            $table->foreignId('insurance_request_id')
                ->nullable()
                ->after('id')
                ->constrained('insurance_requests')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (!Schema::hasColumn('payments', 'insurance_request_id')) {
            return;
        }

        Schema::table('payments', function (Blueprint $table): void {
            $table->dropForeign(['insurance_request_id']);
            $table->dropColumn('insurance_request_id');
        });
    }
};
