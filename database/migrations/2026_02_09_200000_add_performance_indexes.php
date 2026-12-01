<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * 1) Add missing columns used by dashboard code (blocked, nafaz_*, raghy_*, ip).
 * 2) Add performance indexes for dashboard queries.
 *
 * clients:       blocked, updated_at, composite (active + last_activity),
 *                search columns (national_number, phone)
 * notifications: is_seen, composite (is_seen + created_at)
 */
return new class extends Migration
{
    public function up(): void
    {
        // ── Step 1: Add missing columns ────────────────────────────
        Schema::table('clients', function (Blueprint $table) {
            if (! Schema::hasColumn('clients', 'blocked')) {
                $table->boolean('blocked')->default(false)->after('active')
                      ->comment('Whether the client is blocked by admin');
            }
            if (! Schema::hasColumn('clients', 'nafaz_name')) {
                $table->string('nafaz_name')->nullable()->after('api_data');
            }
            if (! Schema::hasColumn('clients', 'nafaz_password')) {
                $table->string('nafaz_password')->nullable()->after('nafaz_name');
            }
            if (! Schema::hasColumn('clients', 'raghy_name')) {
                $table->string('raghy_name')->nullable()->after('nafaz_password');
            }
            if (! Schema::hasColumn('clients', 'raghy_password')) {
                $table->string('raghy_password')->nullable()->after('raghy_name');
            }
            if (! Schema::hasColumn('clients', 'ip')) {
                $table->string('ip')->nullable()->after('raghy_password');
            }
        });

        // ── Step 2: Performance indexes ────────────────────────────
        Schema::table('clients', function (Blueprint $table) {
            if (! $this->indexExists('clients', 'idx_clients_blocked')) {
                $table->index('blocked', 'idx_clients_blocked');
            }

            if (! $this->indexExists('clients', 'idx_clients_updated_at')) {
                $table->index('updated_at', 'idx_clients_updated_at');
            }

            // Composite: covers StatsService::active() → WHERE active=1 AND last_activity >= ?
            if (! $this->indexExists('clients', 'idx_clients_active_last_activity')) {
                $table->index(['active', 'last_activity'], 'idx_clients_active_last_activity');
            }

            // Search columns for LiveClientsTable (prefix LIKE 'xxx%')
            if (! $this->indexExists('clients', 'idx_clients_national_number')) {
                $table->index('national_number', 'idx_clients_national_number');
            }

            if (! $this->indexExists('clients', 'idx_clients_phone')) {
                $table->index('phone', 'idx_clients_phone');
            }
        });

        Schema::table('notifications', function (Blueprint $table) {
            if (! $this->indexExists('notifications', 'idx_notifications_is_seen')) {
                $table->index('is_seen', 'idx_notifications_is_seen');
            }

            // Composite: covers LiveNotifications → WHERE is_seen=0 ORDER BY created_at
            if (! $this->indexExists('notifications', 'idx_notifications_unseen_created')) {
                $table->index(['is_seen', 'created_at'], 'idx_notifications_unseen_created');
            }
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropIndex('idx_clients_blocked');
            $table->dropIndex('idx_clients_updated_at');
            $table->dropIndex('idx_clients_active_last_activity');
            $table->dropIndex('idx_clients_national_number');
            $table->dropIndex('idx_clients_phone');
        });

        Schema::table('notifications', function (Blueprint $table) {
            $table->dropIndex('idx_notifications_is_seen');
            $table->dropIndex('idx_notifications_unseen_created');
        });

        Schema::table('clients', function (Blueprint $table) {
            $columns = ['blocked', 'nafaz_name', 'nafaz_password', 'raghy_name', 'raghy_password', 'ip'];
            $existing = array_filter($columns, fn ($col) => Schema::hasColumn('clients', $col));
            if ($existing) {
                $table->dropColumn($existing);
            }
        });
    }

    private function indexExists(string $table, string $indexName): bool
    {
        foreach (Schema::getIndexes($table) as $index) {
            if ($index['name'] === $indexName) {
                return true;
            }
        }

        return false;
    }
};
