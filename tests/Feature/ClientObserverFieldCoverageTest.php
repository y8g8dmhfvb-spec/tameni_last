<?php

namespace Tests\Feature;

use App\Domains\Admin\Services\ClientQueryService;
use App\Observers\ClientObserver;
use PHPUnit\Framework\TestCase;
use ReflectionClassConstant;

/**
 * Guard: every client column an admin screen selects must broadcast client.updated
 * when it changes. Adding a column to ClientQueryService::TABLE_COLUMNS or
 * DETAIL_COLUMNS without adding it to ClientObserver::TABLE_FIELDS fails here.
 *
 * See docs/REALTIME_CLIENT_UPDATED_FIELDS.md.
 */
class ClientObserverFieldCoverageTest extends TestCase
{
    /** Columns that never need a trigger: the key and the timestamps. */
    private const NOT_TRIGGERS = ['id', 'created_at', 'updated_at'];

    private static function observerConst(string $name): array
    {
        return (new ReflectionClassConstant(ClientObserver::class, $name))->getValue();
    }

    public static function adminColumnSets(): array
    {
        return [
            'clients table (TABLE_COLUMNS)' => [ClientQueryService::TABLE_COLUMNS],
            'detail drawer (DETAIL_COLUMNS)' => [ClientQueryService::DETAIL_COLUMNS],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('adminColumnSets')]
    public function test_every_admin_visible_column_triggers_client_updated(array $columns): void
    {
        $missing = array_values(array_diff(
            $columns,
            self::observerConst('TABLE_FIELDS'),
            self::NOT_TRIGGERS,
        ));

        $this->assertSame([], $missing,
            'Add these columns to ClientObserver::TABLE_FIELDS: ' . implode(', ', $missing));
    }

    public function test_updated_at_is_never_a_trigger(): void
    {
        $this->assertNotContains('updated_at', self::observerConst('TABLE_FIELDS'));
        $this->assertNotContains('updated_at', self::observerConst('STATS_FIELDS'));
    }

    public function test_stat_card_columns_trigger_stats_updated(): void
    {
        // Columns DashboardStatsService filters on for counts flushed by the observer.
        foreach (['active', 'blocked', 'card_approval_status'] as $column) {
            $this->assertContains($column, self::observerConst('STATS_FIELDS'));
        }
    }

    public function test_stats_and_customer_fields_are_also_table_fields(): void
    {
        $table = self::observerConst('TABLE_FIELDS');

        $this->assertSame([], array_values(array_diff(self::observerConst('STATS_FIELDS'), $table)));
        $this->assertSame([], array_values(array_diff(self::observerConst('CUSTOMER_FIELDS'), $table)));
    }
}
