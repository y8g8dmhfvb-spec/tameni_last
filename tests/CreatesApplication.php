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

        // Provide test Vite manifest during test execution if assets have not been built yet (e.g. in CI verify job)
        if (! file_exists(public_path('build/manifest.json'))) {
            @mkdir(public_path('build'), 0755, true);
            file_put_contents(public_path('build/manifest.json'), json_encode([
                'resources/css/app.css' => ['file' => 'assets/css/app.css', 'src' => 'resources/css/app.css'],
                'resources/js/app.js' => ['file' => 'assets/js/app.js', 'src' => 'resources/js/app.js'],
                'resources/js/vendor/jquery-asset.js' => ['file' => 'assets/js/jquery-asset.js', 'src' => 'resources/js/vendor/jquery-asset.js'],
                'node_modules/jquery/dist/jquery.min.js' => ['file' => 'assets/js/jquery.min.js', 'src' => 'node_modules/jquery/dist/jquery.min.js'],
            ]));
        }

        return $app;
    }
}
