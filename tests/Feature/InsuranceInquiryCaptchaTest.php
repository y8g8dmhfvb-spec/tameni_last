<?php

namespace Tests\Feature;

use App\Rules\CaptchaRule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InsuranceInquiryCaptchaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withSession($this->customerAvailabilitySession());
    }

    public function test_captcha_image_is_generated_and_bound_to_the_session(): void
    {
        $response = $this->get(route('insurance-inquiry.captcha'));

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertSessionHas(CaptchaRule::SESSION_KEY);

        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));
        $this->assertStringContainsString('private', $response->headers->get('Cache-Control'));

        $challenge = session(CaptchaRule::SESSION_KEY);

        $this->assertIsArray($challenge);
        $this->assertMatchesRegularExpression('/^[0-9]{4}$/', $challenge['code']);
        $this->assertGreaterThan(now()->getTimestamp(), $challenge['expires_at']);
        $this->assertStringStartsWith("\xFF\xD8", $response->getContent());
    }

    public function test_valid_captcha_is_accepted_once_and_removed_after_validation(): void
    {
        $response = $this->withSession(array_merge($this->customerAvailabilitySession(), [
            CaptchaRule::SESSION_KEY => [
                'code' => '1234',
                'expires_at' => now()->addMinutes(5)->getTimestamp(),
            ],
        ]))->post(route('insuranceInquiryRequest'), [
            '_token' => csrf_token(),
            'captcha_verification' => '1234',
        ]);

        $response->assertStatus(302)
            ->assertSessionHasErrors(['form_type'])
            ->assertSessionMissing(CaptchaRule::SESSION_KEY);

        $errors = session('errors');
        $this->assertFalse($errors->getBag('default')->has('captcha_verification'));
    }

    public function test_invalid_or_missing_captcha_is_rejected_and_consumed(): void
    {
        $invalidResponse = $this->withSession(array_merge($this->customerAvailabilitySession(), [
            CaptchaRule::SESSION_KEY => [
                'code' => '1234',
                'expires_at' => now()->addMinutes(5)->getTimestamp(),
            ],
        ]))->post(route('insuranceInquiryRequest'), [
            '_token' => csrf_token(),
            'captcha_verification' => '4321',
        ]);

        $invalidResponse->assertSessionHasErrors(['captcha_verification'])
            ->assertSessionMissing(CaptchaRule::SESSION_KEY);

        $missingResponse = $this->withSession(array_merge($this->customerAvailabilitySession(), [
            CaptchaRule::SESSION_KEY => [
                'code' => '1234',
                'expires_at' => now()->addMinutes(5)->getTimestamp(),
            ],
        ]))->post(route('insuranceInquiryRequest'), [
            '_token' => csrf_token(),
        ]);

        $missingResponse->assertSessionHasErrors(['captcha_verification'])
            ->assertSessionMissing(CaptchaRule::SESSION_KEY);
    }

    public function test_expired_captcha_is_rejected_and_consumed(): void
    {
        $response = $this->withSession(array_merge($this->customerAvailabilitySession(), [
            CaptchaRule::SESSION_KEY => [
                'code' => '1234',
                'expires_at' => now()->subSecond()->getTimestamp(),
            ],
        ]))->post(route('insuranceInquiryRequest'), [
            '_token' => csrf_token(),
            'captcha_verification' => '1234',
        ]);

        $response->assertSessionHasErrors(['captcha_verification'])
            ->assertSessionMissing(CaptchaRule::SESSION_KEY);
    }

    private function customerAvailabilitySession(): array
    {
        return [
            'customer_availability' => [
                'status' => 'available',
                'country_code' => 'SA',
                'checked_at' => now()->timestamp,
            ],
        ];
    }
}
