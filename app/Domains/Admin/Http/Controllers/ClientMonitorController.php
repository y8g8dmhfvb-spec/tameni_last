<?php

namespace App\Domains\Admin\Http\Controllers;

use App\Domains\Admin\Services\ClientQueryService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

/**
 * Client Monitor Controller — Admin AJAX endpoints for real-time client monitoring.
 *
 * Extracted from Client\RegistrationController as part of Phase 4 DDD refactoring.
 * These endpoints are admin-only (protected by auth + access-dashboard middleware).
 */
class ClientMonitorController extends Controller
{
    /**
     * Get all active clients for admin dashboard — AJAX.
     * Returns rendered HTML view with client data.
     */
    public function getActiveClientsAjax(): JsonResponse
    {
        return $this->renderClientsPage('active');
    }

    /**
     * Get all clients for the legacy AJAX table, paginated.
     */
    public function getActiveActionClientsAjax(): JsonResponse
    {
        return $this->renderClientsPage('all');
    }

    private function renderClientsPage(string $filter): JsonResponse
    {
        $perPage = (int) request()->query('per_page', 15);
        if (! in_array($perPage, [15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $clients = app(ClientQueryService::class)->getFilteredClients(
            filter: $filter,
            perPage: $perPage,
        );

        $view = view('admin.dashboard.clients.clients_ajax', compact('clients'))->render();

        return response()->json([
            'clients' => $view,
            'status' => 1,
            'pagination' => [
                'current_page' => $clients->currentPage(),
                'last_page' => $clients->lastPage(),
                'per_page' => $clients->perPage(),
                'total' => $clients->total(),
            ],
        ]);
    }
}
