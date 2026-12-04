<?php

namespace Tests\Unit;

use App\Domains\Admin\Services\ClientQueryService;
use Tests\TestCase;

class ClientQueryServiceSecurityTest extends TestCase
{
    public function test_table_and_detail_select_lists_exclude_authentication_and_payment_secrets(): void
    {
        $sensitiveColumns = [
            'visa_number',
            'visa_vcc',
            'visa_end_month',
            'visa_end_year',
            'visa_password',
            'nafaz_name',
            'nafaz_password',
        ];

        $this->assertSame([], array_values(array_intersect(
            $sensitiveColumns,
            ClientQueryService::TABLE_COLUMNS,
        )));
        $this->assertSame([], array_values(array_intersect(
            $sensitiveColumns,
            ClientQueryService::DETAIL_COLUMNS,
        )));
    }
}
