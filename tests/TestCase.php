<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->withSession([
            'customer_availability' => [
                'status' => 'available',
                'country_code' => 'SA',
                'checked_at' => now()->timestamp,
            ],
        ]);
    }
}
