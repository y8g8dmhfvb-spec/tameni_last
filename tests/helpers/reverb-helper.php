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
        'name' => 'Test User ' . uniqid(),
        'phone' => '05' . rand(10000000, 99999999),
        'national_id' => '1' . rand(100000000, 999999999),
        'end_point' => 5,
        'verified_visa' => 0,
        'blocked' => 0,
    ]);
    echo json_encode(['id' => $client->id]);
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

    if ($action === 'endpoint') {
        $service->changePath($clientId, (int)$arg);
    } elseif ($action === 'reject') {
        $service->rejectCard($clientId);
    } elseif ($action === 'redirect') {
        $service->customRedirect($clientId, (int)$arg);
    } elseif ($action === 'block') {
        $service->toggleBlocked($clientId);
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
