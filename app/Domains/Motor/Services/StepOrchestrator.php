<?php

namespace App\Domains\Motor\Services;

use App\Domains\Customer\Services\ClientRedirectTarget;
use App\Models\Client;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Orchestrates common client resolution logic used across all steps.
 *
 * - Resolves client from route params or session
 * - Sets/validates session credentials
 * - Provides shared redirect helpers
 */
class StepOrchestrator
{
    /**
     * Load a client for a step view (from route params).
     * Also stores credentials in session for later action calls.
     */
    public function loadClientForView(int $clientId, string $nationalNumber): Client
    {
        $client = Client::where([
            'id'              => $clientId,
            'national_number' => $nationalNumber,
        ])->firstOrFail();

        session([
            'current_client_id'       => $client->id,
            'current_national_number' => $client->national_number,
        ]);

        $this->consumeOperatorRedirect($client);

        return $client;
    }

    /**
     * The customer opened the page the operator sent them to: the redirect is done.
     * Any other page leaves it pending, so the page script still sends them there.
     */
    private function consumeOperatorRedirect(Client $client): void
    {
        if ($client->redirect_step === null) {
            return;
        }
        if (ClientRedirectTarget::stepOfCurrentRequest() !== (int) $client->redirect_step) {
            return;
        }

        Client::whereKey($client->id)
            ->where('redirect_step', $client->redirect_step)
            ->update(['redirect_step' => null]);
        $client->redirect_step = null;
        $client->syncOriginalAttribute('redirect_step');
    }

    /**
     * Load a client for a step action (from session — secure).
     *
     * @throws AccessDeniedHttpException
     * @throws NotFoundHttpException
     */
    public function loadClientForAction(): Client
    {
        $clientId = session('current_client_id');
        $nationalNumber = session('current_national_number');

        if (!$clientId || !$nationalNumber) {
            throw new AccessDeniedHttpException('Unauthorized access - session expired');
        }

        $client = Client::where([
            'id'              => $clientId,
            'national_number' => $nationalNumber,
        ])->firstOrFail();

        return $client;
    }


    /**
     * Build redirect params for a step route.
     *
     * @deprecated Use routeParams() instead — step numbers are in the route paths.
     */
    public function redirectParams(Client $client, int $stepNumber = 0): array
    {
        return [
            $stepNumber,
            'id'              => $client->id,
            'national_number' => $client->national_number,
        ];
    }

    /**
     * Build simple route params (for named routes that only take id + national_number).
     */
    public function routeParams(Client $client): array
    {
        return [
            'id'              => $client->id,
            'national_number' => $client->national_number,
        ];
    }
}
