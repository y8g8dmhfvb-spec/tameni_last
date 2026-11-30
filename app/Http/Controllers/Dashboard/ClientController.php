<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Models\Client;
use App\Domains\Admin\Services\ClientMutationService;
use RealRashid\SweetAlert\Facades\Alert;

/**
 * Client listing and basic CRUD operations.
 *
 * Event workflows → ClientEventController
 * Admin control panel → ClientAdminController
 */
class ClientController extends Controller
{
    public function __construct(private ClientMutationService $clientService) {}

    public function index()
    {
        $data = $this->clientService->getInactiveClients(15);
        return view('admin.dashboard.clients.index', $data);
    }

    public function activeClients()
    {
        $data = $this->clientService->getActiveClientStats();
        return view('admin.dashboard.clients.active_index', $data);
    }

    public function edit(int $client_id)
    {
        $client = Client::with(['mobile_company:id,name', 'service:id,name'])->whereId($client_id)->firstOrFail();
        return view('admin.dashboard.clients.edit', ['client' => $client]);
    }

    public function blocked(int $client_id)
    {
        $this->clientService->toggleBlocked($client_id);
        return redirect()->route('clients.activeClients');
    }

    public function update(StoreClientRequest $request)
    {
        $validated = $request->validated();
        $client = Client::findOrFail($validated['id']);
        $this->clientService->updateFromAdmin($client, $validated);

        Alert::info(' العملاء', 'تم تعديل الخدمة بنجاح');
        return redirect()->route('clients.activeClients');
    }

    public function destroy(Client $client)
    {
        $client->delete();
        Alert::info(' العملاء', 'تم حذف العميل بنجاح');
        return redirect()->route('clients.activeClients');
    }
}
