<?php

namespace App\Domains\Customer\Http\Controllers;

use App\Domains\Customer\Services\ClientDecisionRecorder;
use App\Domains\Customer\Services\ClientWaitStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\LandingPageRequest;
use App\Models\Client;
use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Registration Controller — Handles customer registration and AJAX endpoints.
 *
 * Thin controller: handles HTTP orchestration for client registration,
 * endpoint polling, OTP checks, and visa validation.
 * Extracted from Client\RegistrationController as part of Phase 4 DDD refactoring.
 */
class RegistrationController extends Controller
{
    /**
     * Store national number and create client, redirect to step 1.
     */
    public function storeNationalNumber(LandingPageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $client = Client::firstOrCreate(
            ['national_number' => $validated['national_number']],
            [
                'serial_number' => $validated['serial_number'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'car_made_at' => $validated['year'] ?? null,
                'end_point' => 0,
                'active' => 1,
            ]
        );

        return redirect()->route('stepOneView', [
            1,
            'id' => $client->id,
            'national_number' => $client->national_number,
        ]);
    }

    /**
     * Handle registration with validation (AJAX/API).
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'national_number' => [
                'required',
                'numeric',
                new \App\Rules\SaudiNationalId(),
                'unique:clients,national_number',
            ],
        ], [
            'national_number.required' => 'الرقم الوطني مطلوب',
            'national_number.numeric' => 'الرقم الوطني يجب أن يحتوي على أرقام فقط',
            'national_number.unique' => 'الرقم الوطني مسجل من قبل',
        ]);

        $client = Client::create([
            'national_number' => $validated['national_number'],
            'end_point' => 0,
            'active' => 1,
        ]);

        return response()->json([
            'success' => true,
            'client_id' => $client->id,
            'message' => 'تم التسجيل بنجاح',
        ], 201);
    }

    /**
     * Get client endpoint status — AJAX (session-based IDOR protection).
     */
    public function getEndPointAjax(string $client_id): JsonResponse
    {
        $sessionClientId = session('current_client_id');

        // If session exists, client_id MUST match (prevent IDOR)
        if ($sessionClientId && $sessionClientId != $client_id) {
            return response()->json(['status' => 0, 'end_point' => 0, 'error' => 'Unauthorized'], 403);
        }

        $clientId = $sessionClientId ?? $client_id;
        $client = Client::where('id', $clientId)->first();

        if (!$client) {
            return response()->json(['status' => 0, 'end_point' => 0], 404);
        }

        if (request()->filled('is_stc')) {
            if ($client->stc_a) {
                if ($client->stc_a === 2) {
                    $client->stc_a = 0;
                    $client->save();
                    return response()->json(['status' => 2]);
                }
                return response()->json(['status' => $client->stc_a]);
            }
        }

        $status = ClientWaitStatus::resolve($client);

        if ($status === ClientWaitStatus::BLOCKED) {
            return response()->json(['status' => 4, 'blocked' => true, 'redirect_url' => route('landing')], 423);
        }

        if ($status === ClientWaitStatus::REDIRECT) {
            return response()->json([
                'status' => 3,
                'redirect_url' => ClientWaitStatus::redirectUrl($client),
                'seq' => $this->decisionRecorder()->latestSeq($client->id),
            ]);
        }

        if ($status === ClientWaitStatus::REJECTED) {
            Notification::where('client_id', $clientId)->delete();
            return response()->json(['status' => 2, 'seq' => $this->decisionRecorder()->latestSeq($client->id)]);
        }

        if ($status === ClientWaitStatus::PROCEED) {
            return response()->json(['status' => 1, 'seq' => $this->decisionRecorder()->latestSeq($client->id)]);
        }

        return response()->json([
            'status' => 0,
            'end_point' => $client->end_point ?? 0,
            'seq' => $this->decisionRecorder()->latestSeq($client->id),
        ]);
    }

    private function decisionRecorder(): ClientDecisionRecorder
    {
        return app(ClientDecisionRecorder::class);
    }

    /**
     * Get Nafed OTP status — AJAX.
     */
    public function getNafedOtpAjax(string $client_id): JsonResponse
    {
        // Only the customer who owns this session may read their Nafath code.
        $sessionClientId = session('current_client_id');
        if (!$sessionClientId || (string) $sessionClientId !== (string) $client_id) {
            return response()->json(['status' => 0, 'nafed_otp' => null, 'error' => 'Unauthorized'], 403);
        }

        $client = Client::where('id', $client_id)->first();

        if (!$client) {
            return response()->json(['status' => 0, 'nafed_otp' => null], 404);
        }

        if ($client->nafed_otp) {
            $client->end_point = 12;
            $client->save();
            return response()->json(['status' => 1, 'nafed_otp' => $client->nafed_otp]);
        }

        return response()->json(['status' => 0, 'nafed_otp' => $client->nafed_otp]);
    }

    /**
     * Validate visa number status — AJAX.
     */
    public function validateVisaNumberAjax(string $client_id): JsonResponse
    {
        $client = Client::where('id', $client_id)->firstOrFail();

        if ($client->verified_visa == 1) {
            $confirmation = 1;
        } elseif ($client->verified_visa == -1) {
            $confirmation = 0;
        } else {
            $confirmation = null;
        }

        return response()->json(['status' => $confirmation]);
    }
}
