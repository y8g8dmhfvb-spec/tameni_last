{{-- Live link to the operator dashboard (Reverb/Echo), one per page: see resources/js/customer-live.js --}}
@if (isset($client) && $client instanceof \App\Models\Client && (string) session('current_client_id') === (string) $client->id)
    <script>
        window.REVERB_CONFIG = window.REVERB_CONFIG || @json(\App\Support\LiveBroadcast::clientConfig());
        window.CUSTOMER_LIVE = {
            clientId: @json((string) $client->id),
            statusUrl: @json(route('client.getEndPointAjax', $client->id))
        };
    </script>
    @vite('resources/js/customer-live.js')
@endif
