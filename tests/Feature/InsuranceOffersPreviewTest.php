<?php

namespace Tests\Feature;

use App\Http\Middleware\AutoSaveFormData;
use App\Http\Middleware\CacheStaticAssets;
use App\Http\Middleware\TrackDevice;
use App\Http\Middleware\TrackVisitor;
use App\Models\Insurance;
use App\Services\InsurancePricingService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class InsuranceOffersPreviewTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (!Schema::hasTable('insurances')) {
            Schema::create('insurances', function (Blueprint $table): void {
                $table->id();
                $table->unsignedTinyInteger('insurance_type');
                $table->longText('image');
                $table->decimal('price', 10, 3);
                $table->unsignedTinyInteger('status');
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('insurance_benefits')) {
            Schema::create('insurance_benefits', function (Blueprint $table): void {
                $table->id();
                $table->bigInteger('insurance_id');
                $table->string('benefit_title');
                $table->timestamps();
            });
        }
    }

    public function test_insurance_offers_render_real_blade_catalog_with_synthetic_data_and_local_logos(): void
    {
        $this->disableTrackingMiddleware();
        $thirdParty = Insurance::create([
            'insurance_type' => 1,
            'image' => 'style_files/frontend/img/partner/ACIG.svg',
            'price' => 1250,
            'status' => 1,
        ]);
        $comprehensive = Insurance::create([
            'insurance_type' => 2,
            'image' => 'missing-preview-logo.svg',
            'price' => 2480,
            'status' => 1,
        ]);
        Insurance::create([
            'insurance_type' => 1,
            'image' => 'missing-inactive-logo.svg',
            'price' => 9999,
            'status' => 2,
        ]);

        $thirdParty->insuranceBenefits()->create([
            'benefit_title' => 'Synthetic roadside assistance',
        ]);
        $comprehensive->insuranceBenefits()->create([
            'benefit_title' => 'Synthetic vehicle protection',
        ]);

        $this->get('/insuranceType')
            ->assertOk()
            ->assertViewIs('insuranceType')
            ->assertSee('1,250.00')
            ->assertSee('Synthetic roadside assistance')
            ->assertSee('Synthetic vehicle protection')
            ->assertSee(asset('style_files/frontend/img/partner/ACIG.svg'), false)
            ->assertSee(asset('style_files/shared/images_default/default.jpg'), false)
            ->assertSee('method="POST" class="insurance-form"', false)
            ->assertDontSee('9,999.00');
    }

    public function test_insurance_pricing_service_calculates_synthetic_catalog_price(): void
    {
        $insurance = new Insurance(['price' => 123.45]);

        $this->assertSame([
            'base_price' => 123.45,
            'discount' => 0.0,
            'subtotal' => 123.45,
            'vat' => 18.52,
            'total' => 141.97,
        ], app(InsurancePricingService::class)->calculate($insurance));
    }

    public function test_geo_check_endpoint_is_no_longer_registered(): void
    {
        $this->get('/geo-check')
            ->assertNotFound();
    }

    private function disableTrackingMiddleware(): void
    {
        $this->withoutMiddleware([
            TrackVisitor::class,
            TrackDevice::class,
            AutoSaveFormData::class,
            CacheStaticAssets::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
        ]);
    }
}
