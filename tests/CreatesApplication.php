<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;

trait CreatesApplication
{
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        // Safety net: the suite uses RefreshDatabase, which wipes the database.
        // Real process env vars (e.g. a CI job's DB_CONNECTION=mysql) win over
        // phpunit.xml, so refuse to run anywhere but in-memory SQLite.
        $connection = $app['config']->get('database.default');
        $database = $app['config']->get("database.connections.{$connection}.database");
        if ($connection !== 'sqlite' || $database !== ':memory:') {
            throw new \RuntimeException(
                "Tests must run on in-memory SQLite, got [{$connection}] [{$database}]. "
                .'Unset DB_CONNECTION/DB_DATABASE or set them to sqlite / :memory:.'
            );
        }

        return $app;
    }
}
