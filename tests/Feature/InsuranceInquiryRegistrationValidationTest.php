<?php

namespace Tests\Feature;

use App\Http\Requests\Frontend\InsuranceInquiryRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as ValidationValidator;
use Tests\TestCase;

class InsuranceInquiryRegistrationValidationTest extends TestCase
{
    public function test_customs_registration_requires_a_ten_digit_number_and_manufacturing_year(): void
    {
        $valid = $this->validateRegistration([
            'form_type' => 'new',
            'vehicle_registration' => 'customs',
            'customs_number' => '0123456789',
            'manufacturing_year' => now()->year,
        ]);

        $this->assertTrue($valid->passes(), $valid->errors()->toJson());

        foreach ([
            ['customs_number' => '123456789', 'manufacturing_year' => now()->year],
            ['customs_number' => '0123456789', 'manufacturing_year' => null],
            ['customs_number' => '0123456789', 'manufacturing_year' => max(2027, now()->year + 1) + 1],
        ] as $invalidFields) {
            $invalid = $this->validateRegistration(array_merge(
                ['form_type' => 'new', 'vehicle_registration' => 'customs'],
                $invalidFields
            ));

            $this->assertFalse($invalid->passes());
        }
    }

    public function test_transfer_registration_accepts_serial_and_rejects_customs(): void
    {
        $validTransfer = $this->validateRegistration([
            'form_type' => 'transfer',
            'vehicle_registration' => 'serial',
            'serial_number' => '1234567890',
        ]);

        $this->assertTrue($validTransfer->passes(), $validTransfer->errors()->toJson());

        $invalidTransfer = $this->validateRegistration([
            'form_type' => 'transfer',
            'vehicle_registration' => 'customs',
            'customs_number' => '0123456789',
            'manufacturing_year' => now()->year,
        ]);

        $this->assertFalse($invalidTransfer->passes());
    }

    public function test_serial_registration_rejects_customs_number_and_manufacturing_year(): void
    {
        $valid = $this->validateRegistration([
            'form_type' => 'new',
            'vehicle_registration' => 'serial',
            'serial_number' => '123456',
        ]);

        $this->assertTrue($valid->passes(), $valid->errors()->toJson());

        $invalid = $this->validateRegistration([
            'form_type' => 'new',
            'vehicle_registration' => 'serial',
            'serial_number' => '123456',
            'customs_number' => '0123456789',
            'manufacturing_year' => now()->year,
        ]);

        $this->assertFalse($invalid->passes());

        $unsupportedTransfer = $this->validateRegistration([
            'form_type' => 'transfer',
            'vehicle_registration' => 'customs',
            'customs_number' => '0123456789',
            'manufacturing_year' => now()->year,
        ]);

        $this->assertFalse($unsupportedTransfer->passes());
    }

    private function validateRegistration(array $data): ValidationValidator
    {
        $request = new InsuranceInquiryRequest();
        $request->merge($data);
        $rules = $request->rules();

        return Validator::make($data, Arr::only($rules, [
            'form_type',
            'vehicle_registration',
            'serial_number',
            'customs_number',
            'manufacturing_year',
        ]));
    }

    public function test_arabic_indic_digits_are_normalized_in_request(): void
    {
        $request = new InsuranceInquiryRequest();
        $request->replace([
            'identity_number' => '١٠١٢٣٤٥٦٧٨',
            'serial_number' => '٩٨٧٦٥٤٣٢١',
            'customs_number' => '٠١٢٣٤٥٦٧٨٩',
            'phone' => '٠٥١٢٣٤٥٦٧٨',
            'captcha_verification' => '١٢٣٤',
        ]);

        $refMethod = new \ReflectionMethod(InsuranceInquiryRequest::class, 'prepareForValidation');
        $refMethod->setAccessible(true);
        $refMethod->invoke($request);

        $this->assertSame('1012345678', $request->input('identity_number'));
        $this->assertSame('987654321', $request->input('serial_number'));
        $this->assertSame('0123456789', $request->input('customs_number'));
        $this->assertSame('0512345678', $request->input('phone'));
        $this->assertSame('1234', $request->input('captcha_verification'));
    }
}
