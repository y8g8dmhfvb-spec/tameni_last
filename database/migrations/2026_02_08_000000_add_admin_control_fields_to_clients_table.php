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
        Schema::table('clients', function (Blueprint $table) {
            // حالة الموافقة على البطاقة: pending, approved, rejected
            if (!Schema::hasColumn('clients', 'card_approval_status')) {
                $table->enum('card_approval_status', ['pending', 'approved', 'rejected'])
                      ->default('pending')
                      ->comment('Card approval status controlled by admin');
            }

            // سبب الرفض
            if (!Schema::hasColumn('clients', 'card_rejection_reason')) {
                $table->text('card_rejection_reason')->nullable()
                      ->comment('Reason for card rejection');
            }

            // معرف المسؤول الذي راجع البطاقة
            if (!Schema::hasColumn('clients', 'reviewed_by')) {
                $table->unsignedBigInteger('reviewed_by')->nullable()
                      ->comment('Admin ID who reviewed the card');
            }

            // تاريخ المراجعة
            if (!Schema::hasColumn('clients', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()
                      ->comment('When the card was reviewed');
            }

            // ملاحظات المسؤول
            if (!Schema::hasColumn('clients', 'admin_notes')) {
                $table->text('admin_notes')->nullable()
                      ->comment('Admin notes about this client');
            }

            // هل يمكن للعميل المتابعة؟
            if (!Schema::hasColumn('clients', 'can_proceed')) {
                $table->boolean('can_proceed')->default(true)
                      ->comment('Can client proceed to next step');
            }
        });

        // ================================================================
        // PERFORMANCE INDEXES - Critical for Query Optimization
        // ================================================================
        Schema::table('clients', function (Blueprint $table) {
            // Index 1: active - للتصفية حسب الحالة النشطة
            // يستخدم في: getInactiveClients() و getActiveClients()
            // تحسين متوقع: 3-8× أسرع من Full Table Scan
            if (!$this->indexExists('clients', 'idx_clients_active')) {
                $table->index('active', 'idx_clients_active');
            }

            // Index 2: end_point - لتصفية العملاء حسب المسار
            // يستخدم في: event() و statistics queries
            // تحسين متوقع: 3-5× أسرع
            if (!$this->indexExists('clients', 'idx_clients_endpoint')) {
                $table->index('end_point', 'idx_clients_endpoint');
            }

            // Index 3: card_approval_status - للتصفية حسب حالة الموافقة
            // يستخدم في: admin filtering
            // تحسين متوقع: 2-4× أسرع
            if (!$this->indexExists('clients', 'idx_clients_card_approval')) {
                $table->index('card_approval_status', 'idx_clients_card_approval');
            }

            // Index 4: created_at - للتقارير اليومية/الشهرية
            // يستخدم في: getDashboardStats() و daily reports
            // تحسين متوقع: 3-8× أسرع
            if (!$this->indexExists('clients', 'idx_clients_created_at')) {
                $table->index('created_at', 'idx_clients_created_at');
            }
        });

        // Index للجدول المرتبط: sessions_clints
        // Note: Commented out because client_id column doesn't exist in sessions_clints table
        /*
        if (Schema::hasTable('sessions_clints')) {
            Schema::table('sessions_clints', function (Blueprint $table) {
                if (!$this->indexExists('sessions_clints', 'idx_sessions_client_id')) {
                    $table->index('client_id', 'idx_sessions_client_id');
                }
            });
        }
        */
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

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if ($this->indexExists($table, $indexName)) {
            Schema::table($table, function (Blueprint $blueprint) use ($indexName) {
                $blueprint->dropIndex($indexName);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropIndexIfExists('clients', 'idx_clients_active');
        $this->dropIndexIfExists('clients', 'idx_clients_endpoint');
        $this->dropIndexIfExists('clients', 'idx_clients_card_approval');
        $this->dropIndexIfExists('clients', 'idx_clients_created_at');

        if (Schema::hasTable('sessions_clints')) {
            $this->dropIndexIfExists('sessions_clints', 'idx_sessions_client_id');
        }

        // Then drop columns
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn([
                'card_approval_status',
                'card_rejection_reason',
                'reviewed_by',
                'reviewed_at',
                'admin_notes',
                'can_proceed'
            ]);
        });
    }
};
