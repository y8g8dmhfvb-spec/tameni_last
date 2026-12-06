<?php

namespace Tests\Unit;

use App\Support\BankConstants;
use Tests\TestCase;

class BankConstantsTest extends TestCase
{
    /**
     * Test resolving bank for known Mada BINs.
     */
    public function test_resolves_known_saudi_banks(): void
    {
        $rajhi = BankConstants::resolveBank('4588380011223344');
        $this->assertNotNull($rajhi);
        $this->assertEquals('rajhi', $rajhi['key']);
        $this->assertEquals('مصرف الراجحي', $rajhi['name_ar']);

        $snb = BankConstants::resolveBank('5888450011223344');
        $this->assertNotNull($snb);
        $this->assertEquals('snb', $snb['key']);
        $this->assertEquals('البنك الأهلي السعودي', $snb['name_ar']);

        $riyad = BankConstants::resolveBank('4030240011223344');
        $this->assertNotNull($riyad);
        $this->assertEquals('riyad', $riyad['key']);
    }

    /**
     * Test resolving card brands.
     */
    public function test_resolves_card_brands(): void
    {
        $mada = BankConstants::resolveCardBrand('4588380011223344');
        $this->assertEquals('mada', $mada['brand']);

        $visa = BankConstants::resolveCardBrand('4111111111111111');
        $this->assertEquals('visa', $visa['brand']);

        $mastercard = BankConstants::resolveCardBrand('5105105105105100');
        $this->assertEquals('mastercard', $mastercard['brand']);
    }

    /**
     * Test null or empty card returns null.
     */
    public function test_returns_null_for_empty_card(): void
    {
        $this->assertNull(BankConstants::resolveBank(null));
        $this->assertNull(BankConstants::resolveBank(''));
    }
}
