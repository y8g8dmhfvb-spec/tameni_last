<?php

namespace App\Domains\Customer\Models;

use App\Models\Client;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClientDecision extends Model
{
    public const UPDATED_AT = null;

    public const TYPE_APPROVE_CARD = 'approve_card';
    public const TYPE_REJECT_CARD = 'reject_card';
    public const TYPE_REDIRECT = 'redirect';
    public const TYPE_SEND_OTP = 'send_otp';
    public const TYPE_NAFATH = 'nafath';
    public const TYPE_BLOCK = 'block';
    public const TYPE_UNBLOCK = 'unblock';

    protected $fillable = ['client_id', 'seq', 'type', 'status', 'end_point', 'target_step'];

    protected $casts = [
        'client_id' => 'integer',
        'seq' => 'integer',
        'status' => 'integer',
        'end_point' => 'integer',
        'target_step' => 'integer',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /** Payload sent to the customer's browser: no card or personal data. */
    public function toStreamPayload(?Client $client = null): array
    {
        $payload = [
            'seq' => $this->seq,
            'type' => $this->type,
            'status' => $this->status,
            'end_point' => $this->end_point,
        ];

        if ($this->status === \App\Domains\Customer\Services\ClientWaitStatus::REDIRECT && $this->target_step !== null && $client) {
            $payload['redirect_url'] = \App\Domains\Customer\Services\ClientRedirectTarget::url($client, $this->target_step);
        }
        if ($this->status === \App\Domains\Customer\Services\ClientWaitStatus::BLOCKED) {
            $payload['redirect_url'] = route('landing');
        }

        return $payload;
    }
}
