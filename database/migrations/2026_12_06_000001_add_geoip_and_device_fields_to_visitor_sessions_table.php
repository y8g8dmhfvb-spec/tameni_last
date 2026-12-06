<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('visitor_sessions')) {
            Schema::table('visitor_sessions', function (Blueprint $table) {
                if (! Schema::hasColumn('visitor_sessions', 'country_code')) {
                    $table->string('country_code', 5)->nullable()->index();
                }
                if (! Schema::hasColumn('visitor_sessions', 'country')) {
                    $table->string('country', 100)->nullable();
                }
                if (! Schema::hasColumn('visitor_sessions', 'city')) {
                    $table->string('city', 100)->nullable();
                }
                if (! Schema::hasColumn('visitor_sessions', 'device_type')) {
                    $table->string('device_type', 50)->nullable()->index();
                }
                if (! Schema::hasColumn('visitor_sessions', 'browser')) {
                    $table->string('browser', 100)->nullable();
                }
                if (! Schema::hasColumn('visitor_sessions', 'os')) {
                    $table->string('os', 100)->nullable();
                }
                if (! Schema::hasColumn('visitor_sessions', 'fingerprint')) {
                    $table->string('fingerprint', 255)->nullable()->index();
                }
                if (! Schema::hasColumn('visitor_sessions', 'is_blocked')) {
                    $table->boolean('is_blocked')->default(false)->index();
                }
                if (! Schema::hasColumn('visitor_sessions', 'blocked_reason')) {
                    $table->string('blocked_reason', 100)->nullable();
                }
                if (! Schema::hasColumn('visitor_sessions', 'isp')) {
                    $table->string('isp', 255)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('visitor_sessions')) {
            Schema::table('visitor_sessions', function (Blueprint $table) {
                $columns = [
                    'country_code',
                    'country',
                    'city',
                    'device_type',
                    'browser',
                    'os',
                    'fingerprint',
                    'is_blocked',
                    'blocked_reason',
                    'isp',
                ];

                foreach ($columns as $column) {
                    if (Schema::hasColumn('visitor_sessions', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
