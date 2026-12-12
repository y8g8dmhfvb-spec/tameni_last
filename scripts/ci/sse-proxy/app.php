<?php

/**
 * Test-side helper for the SSE-behind-proxy check. Boots the real application
 * (same .env the PHP-FPM workers use) and acts as the customer's session and
 * as the operator, so the stream is exercised end to end through Nginx.
 *
 *   php app.php client             -> {"client_id":..,"cookie_name":..,"cookie":..}
 *   php app.php decide <id> <type> -> {"seq":..}   type: redirect|send_otp|nafath|approve_card|reject_card
 *   php app.php latest <id>        -> {"seq":..}
 *
 * Never deployed: lives under scripts/ci and refuses to run in production.
 */

use App\Domains\Customer\Models\ClientDecision;
use App\Domains\Customer\Services\ClientDecisionRecorder;
use App\Models\Client;
use Illuminate\Cookie\CookieValuePrefix;
use Illuminate\Support\Facades\Crypt;

$root = getenv('SSE_APP_ROOT') ?: dirname(__DIR__, 3);
require $root . '/vendor/autoload.php';
$app = require $root . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

if (app()->environment('production')) {
    fwrite(STDERR, "refusing to run against a production environment\n");
    exit(1);
}

$out = fn (array $data) => print(json_encode($data) . "\n");
[$cmd, $id, $type] = array_pad(array_slice($argv, 1), 3, null);

switch ($cmd) {
    case 'client':
        $client = Client::factory()->create(['end_point' => 0, 'can_proceed' => false, 'verified_visa' => 0, 'blocked' => 0]);

        // A real session, stored by the configured driver, owning this client.
        $session = app('session')->driver();
        $session->start();
        $session->put('current_client_id', $client->id);
        $session->save();

        $name = config('session.cookie');
        $value = Crypt::encrypt(CookieValuePrefix::create($name, Crypt::getKey()) . $session->getId(), false);
        $out(['client_id' => $client->id, 'cookie_name' => $name, 'cookie' => $value]);
        break;

    case 'decide':
        $changes = match ($type) {
            'redirect' => ['end_point' => 7, 'can_proceed' => true],
            'send_otp' => ['end_point' => 5, 'can_proceed' => true],
            'nafath' => ['end_point' => 11, 'can_proceed' => true],
            'approve_card' => ['card_approval_status' => 'approved', 'verified_visa' => 1, 'can_proceed' => true],
            'reject_card' => ['card_approval_status' => 'rejected', 'verified_visa' => -1, 'can_proceed' => false],
            'note' => ['last_activity' => now()], // non-terminal: customer keeps waiting
            default => throw new InvalidArgumentException("unknown decision type {$type}"),
        };
        $decisionType = $type === 'note' ? ClientDecision::TYPE_REDIRECT : $type;
        $decision = app(ClientDecisionRecorder::class)->record(Client::findOrFail((int) $id), $decisionType, $changes);
        $out(['seq' => $decision->seq, 'status' => $decision->status]);
        break;

    case 'latest':
        $out(['seq' => app(ClientDecisionRecorder::class)->latestSeq((int) $id)]);
        break;

    default:
        fwrite(STDERR, "usage: php app.php client|decide <id> <type>|latest <id>\n");
        exit(2);
}
