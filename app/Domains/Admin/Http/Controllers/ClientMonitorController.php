<?php

namespace App\Domains\Admin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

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
        $clients = Client::where('active', 1)
            ->select(
                'clients.id as id',
                'clients.phone',
                'clients.ip',
                'clients.blocked',
                'clients.national_number',
                'clients.network_id',
                'clients.first_name',
                'clients.last_name',
                'clients.active',
                'clients.updated_at',
                'clients.end_point',
                'clients.created_at',
                'clients.last_activity'
            )
            ->with('mobile_company')
            ->orderBy('updated_at', 'desc')
            ->get();

        $view = view('admin.dashboard.clients.clients_ajax', compact('clients'))->render();

        return response()->json(['clients' => $view, 'status' => 1]);
    }

    /**
     * Get currently active (last 5 min) clients for admin dashboard — AJAX.
     * Returns rendered HTML view with active client data + session counts.
     */
    public function getActiveActionClientsAjax(): JsonResponse
    {
        $activePeriod = Carbon::now()->subMinutes(5)->timezone('UTC');

        $clients = Client::where(function ($query) use ($activePeriod) {
            $query->whereNotNull('last_activity')
                ->where('last_activity', '>=', $activePeriod->format('Y-m-d H:i:s'));
        })
            ->select(
                'clients.id as id',
                'clients.phone',
                'clients.ip',
                'clients.blocked',
                'clients.national_number',
                'clients.network_id',
                'clients.first_name',
                'clients.last_name',
                'clients.active',
                'clients.updated_at',
                'clients.end_point',
                'clients.created_at',
                'clients.last_activity'
            )
            ->with('mobile_company:id,name')
            ->orderBy('last_activity', 'desc')
            ->limit(200)
            ->get();

        $active = $clients->count();
        $all_visits = (int) Cache::remember('stats.visits', 60, fn() => \App\Models\ClientSession::count());

        $view = view('admin.dashboard.clients.clients_ajax', compact('clients', 'active', 'all_visits'))->render();

        return response()->json(['clients' => $view, 'status' => 1]);
    }
}
