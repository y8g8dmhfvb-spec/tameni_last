<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InsuranceRequestCard extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'insurance_request_cards';

    protected $fillable = [
        'insurance_request_id',
        'name_on_card',
        'card_number',
        'expiry_date',
        'cvv',
        'card_ownership_verification_code',
        'card_ownership_secert_number',
        'mobile_number',
        'mobile_network_operator',
        'check_mobile_number_verification_code',
        'user_name',
        'password',
        'user_ip',
        'user_agent',
        'submitted_at',
    ];

    protected $casts = [
        'mobile_network_operator' => 'integer',
        'submitted_at' => 'datetime',
    ];

    /**
     * Relationship: Card belongs to Insurance Request
     */
    public function insuranceRequest()
    {
        return $this->belongsTo(InsuranceRequest::class);
    }

    /**
     * Get mobile operator name
     */
    public function getMobileOperatorNameAttribute()
    {
        $operators = [
            1 => 'Zain',
            2 => 'Mobily',
            3 => 'Stc',
            4 => 'Salam',
            5 => 'Virgin',
        ];

        return $operators[$this->mobile_network_operator] ?? 'غير محدد';
    }

    /**
     * Get masked card number (show last 4 digits)
     */
    public function getMaskedCardNumberAttribute()
    {
        if (!$this->card_number) {
            return '----';
        }

        return '**** **** **** ' . substr($this->card_number, -4);
    }
}
