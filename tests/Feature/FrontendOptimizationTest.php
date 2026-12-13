<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Client;

class FrontendOptimizationTest extends TestCase
{
    /**
     * Test that Step 11 uses responsive min-height and visible overflow (no fixed 997px style).
     */
    public function test_step_eleven_view_has_responsive_height_and_no_fixed_overflow(): void
    {
        $client = new Client();
        $client->id = 12345;
        $client->national_number = '1000000000';
        $client->phone = '0500000000';
        $client->step = 11;

        $view = $this->view('frontend.steps.step-eleven', ['client' => $client]);

        // Assert presence of responsive viewport units
        $view->assertSee('min-height: 70dvh', false);
        $view->assertSee('overflow: visible', false);
        $view->assertSee('isolation: isolate', false);

        // Assert absence of rigid height styling rule
        $view->assertDontSee('height: 997px', false);
        $view->assertDontSee('overflow-y: scroll', false);
    }

    /**
     * Test that SweetAlert2 CDN is not duplicated in layouts.bottom and jQuery is guarded.
     */
    public function test_bottom_layout_removes_duplicate_sweetalert_cdn_and_guards_jquery(): void
    {
        $content = file_get_contents(resource_path('views/layouts/bottom.blade.php'));

        // SweetAlert2 CDN script must not be directly requested
        $this->assertStringNotContainsString('src="https://cdn.jsdelivr.net/npm/sweetalert2@11"', $content);

        // jQuery CDN must be guarded to avoid double download
        $this->assertStringContainsString("typeof window.jQuery === 'undefined'", $content);
    }

    /**
     * Test that resources/js/app.js exposes both window.SWal and window.Swal.
     */
    public function test_app_js_defines_both_swal_globals(): void
    {
        $appJs = file_get_contents(resource_path('js/app.js'));

        $this->assertStringContainsString('window.SWal = Swal;', $appJs);
        $this->assertStringContainsString('window.Swal = Swal;', $appJs);
    }
}
