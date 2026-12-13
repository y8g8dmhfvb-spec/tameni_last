<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Adds missing database indexes for better query performance
     */
    public function up(): void
    {
        // Add indexes to clients table
        Schema::table('clients', function (Blueprint $table) {
            // Blocked status - frequently used in WHERE clauses
            if (!$this->indexExists('clients', 'clients_blocked_index')) {
                $table->index('blocked', 'clients_blocked_index');
            }

            // Service ID - foreign key + frequent joins
            if (!$this->indexExists('clients', 'clients_service_id_index')) {
                $table->index('service_id', 'clients_service_id_index');
            }

            // Network ID - foreign key + frequent joins
            if (!$this->indexExists('clients', 'clients_network_id_index')) {
                $table->index('network_id', 'clients_network_id_index');
            }

            // Phone - used for OTP lookups
            if (!$this->indexExists('clients', 'clients_phone_index')) {
                $table->index('phone', 'clients_phone_index');
            }

            // Last activity - used for active clients queries
            if (!$this->indexExists('clients', 'clients_last_activity_index')) {
                $table->index('last_activity', 'clients_last_activity_index');
            }

            // Composite index for active clients (active + last_activity)
            if (!$this->indexExists('clients', 'clients_active_last_activity_index')) {
                $table->index(['active', 'last_activity'], 'clients_active_last_activity_index');
            }

            // Composite index for end point filtering
            if (!$this->indexExists('clients', 'clients_active_end_point_index')) {
                $table->index(['active', 'end_point'], 'clients_active_end_point_index');
            }
        });

        // Add indexes to violation_infos table
        if (Schema::hasTable('violation_infos')) {
            Schema::table('violation_infos', function (Blueprint $table) {
                // Status - frequently used in WHERE clauses
                if (!$this->indexExists('violation_infos', 'violation_infos_status_index')) {
                    $table->index('status', 'violation_infos_status_index');
                }

                // Client ID - if not already indexed by foreign key
                if (!$this->indexExists('violation_infos', 'violation_infos_client_id_index')) {
                    $table->index('client_id', 'violation_infos_client_id_index');
                }
            });
        }

        // Add indexes to sessions_clints table
        if (Schema::hasTable('sessions_clints')) {
            Schema::table('sessions_clints', function (Blueprint $table) {
                // Session ID - frequent lookups
                if (!$this->indexExists('sessions_clints', 'sessions_clints_session_id_index')) {
                    $table->index('session_id', 'sessions_clints_session_id_index');
                }

                // Created at - for session cleanup
                if (!$this->indexExists('sessions_clints', 'sessions_clints_created_at_index')) {
                    $table->index('created_at', 'sessions_clints_created_at_index');
                }
            });
        }

        // Add indexes to notifications table
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                // Created at - for sorting
                if (!$this->indexExists('notifications', 'notifications_created_at_index')) {
                    $table->index('created_at', 'notifications_created_at_index');
                }

                // Composite for client notifications
                if (!$this->indexExists('notifications', 'notifications_client_id_created_at_index')) {
                    $table->index(['client_id', 'created_at'], 'notifications_client_id_created_at_index');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop notifications indexes
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->dropIndex('notifications_client_id_created_at_index');
                $table->dropIndex('notifications_created_at_index');
            });
        }

        // Drop sessions_clints indexes
        if (Schema::hasTable('sessions_clints')) {
            Schema::table('sessions_clints', function (Blueprint $table) {
                $table->dropIndex('sessions_clints_created_at_index');
                $table->dropIndex('sessions_clints_session_id_index');
            });
        }

        // Drop violation_infos indexes
        if (Schema::hasTable('violation_infos')) {
            Schema::table('violation_infos', function (Blueprint $table) {
                $table->dropIndex('violation_infos_client_id_index');
                $table->dropIndex('violation_infos_status_index');
            });
        }

        // Drop clients indexes
        Schema::table('clients', function (Blueprint $table) {
            $table->dropIndex('clients_active_end_point_index');
            $table->dropIndex('clients_active_last_activity_index');
            $table->dropIndex('clients_last_activity_index');
            $table->dropIndex('clients_phone_index');
            $table->dropIndex('clients_network_id_index');
            $table->dropIndex('clients_service_id_index');
            $table->dropIndex('clients_blocked_index');
        });
    }

    /**
     * Check if index exists on table
     *
     * @param string $table
     * @param string $indexName
     * @return bool
     */
    private function indexExists(string $table, string $indexName): bool
    {
        return Schema::hasIndex($table, $indexName);
    }
};
