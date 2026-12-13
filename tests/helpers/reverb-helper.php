<?php

require __DIR__ . '/../../vendor/autoload.php';
$app = require_once __DIR__ . '/../../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Client;
use App\Domains\Admin\Services\ClientMutationService;
use Pusher\Pusher;

$cmd = $argv[1] ?? null;

if ($cmd === 'create_client') {
    $client = Client::create([
        // Columns as defined by the clients migration (national_number is NOT NULL).
        'first_name' => 'Test',
        'last_name' => 'User ' . uniqid(),
        'phone' => '05' . rand(10000000, 99999999),
        'national_number' => '1' . rand(100000000, 999999999),
        'end_point' => isset($argv[2]) ? (int)$argv[2] : 11,
        'verified_visa' => 0,
        'blocked' => 0,
    ]);
    echo json_encode(['id' => $client->id, 'national_number' => $client->national_number]);
    exit(0);
}

if ($cmd === 'auth_channel') {
    $clientId = $argv[2];
    $socketId = $argv[3];
    $channelName = 'private-customer.' . $clientId;
    
    $reverbKey = config('reverb.apps.apps.0.key', env('REVERB_APP_KEY', 'test_key'));
    $reverbSecret = config('reverb.apps.apps.0.secret', env('REVERB_APP_SECRET', 'test_secret'));

    $pusher = new Pusher($reverbKey, $reverbSecret, '12345');
    $auth = $pusher->authorizeChannel($channelName, $socketId);
    echo $auth;
    exit(0);
}

if ($cmd === 'decide') {
    $clientId = $argv[2];
    $action = $argv[3];
    $arg = $argv[4] ?? null;

    $service = app(ClientMutationService::class);

    // Same entry points the dashboard uses, so the test exercises the real code paths.
    if ($action === 'endpoint') {
        $service->changeClientPath((int) $clientId, (int) $arg);
    } elseif ($action === 'reject') {
        $service->rejectCard((int) $clientId, 'CI test rejection');
    } elseif ($action === 'redirect') {
        // ReferenceDashboardController::sendClientTo() is the dashboard's "send to step" command.
        $controller = app(\App\Http\Controllers\Dashboard\ReferenceDashboardController::class);
        $send = new ReflectionMethod($controller, 'sendClientTo');
        $send->setAccessible(true);
        $send->invoke($controller, Client::findOrFail($clientId), (int) $arg);
    } elseif ($action === 'block') {
        $service->toggleBlocked((int) $clientId);
    }

    $client = Client::find($clientId);
    echo json_encode([
        'id' => $client->id,
        'end_point' => $client->end_point,
        'verified_visa' => $client->verified_visa,
        'blocked' => $client->blocked,
        'redirect_step' => $client->redirect_step,
    ]);
    exit(0);
}

echo json_encode(['error' => 'Unknown command']);
exit(1);
