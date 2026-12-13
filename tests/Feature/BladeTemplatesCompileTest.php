<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Symfony\Component\Finder\Finder;
use Tests\TestCase;

/**
 * Compiles every Blade view and parses the result as PHP.
 *
 * `php artisan view:cache` only writes compiled files; it never parses them, so a
 * template that compiles to invalid PHP (for example a JSON-LD "@context" key, which
 * Laravel 11+ treats as the @context directive) passes view:cache and then fails
 * with a 500 on the first request.
 */
class BladeTemplatesCompileTest extends TestCase
{
    public function test_every_blade_view_compiles_to_valid_php(): void
    {
        $failures = [];
        $count = 0;

        foreach (Finder::create()->files()->in(resource_path('views'))->name('*.blade.php') as $file) {
            $count++;
            $compiled = Blade::compileString($file->getContents());

            try {
                token_get_all($compiled, TOKEN_PARSE);
            } catch (\ParseError $e) {
                $failures[] = $file->getRelativePathname().': '.$e->getMessage();
            }
        }

        $this->assertGreaterThan(0, $count);
        $this->assertSame([], $failures, "Blade views that compile to invalid PHP:\n".implode("\n", $failures));
    }
}
