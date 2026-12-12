<?php

namespace App\Domains\Customer\Http\Controllers;

use App\Domains\Customer\Models\ClientDecision;
use App\Domains\Customer\Services\ClientDecisionRecorder;
use App\Domains\Customer\Services\ClientWaitStatus;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Server-Sent Events stream of operator decisions for the customer waiting on
 * steps 7 and 11. Replaces the 5-second polling of /getEndPoint.
 *
 * Events:
 *   snapshot  current state on a fresh connection (no cursor); id = latest seq
 *   decision  one row of client_decisions, in seq order; id = seq
 *
 * Ordering: every event carries `id: <seq>`. The browser sends it back as
 * Last-Event-ID on reconnect, and only rows with a larger seq are sent, in
 * ascending order, so nothing is skipped, duplicated or reordered.
 */
class ClientDecisionStreamController extends Controller
{
    public function __construct(private readonly ClientDecisionRecorder $recorder)
    {
    }

    public function __invoke(Request $request, string $client_id): Response
    {
        // Stricter than the polling endpoint: the session must own this client.
        $sessionClientId = session('current_client_id');
        if (!$sessionClientId || (string) $sessionClientId !== (string) $client_id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $clientId = (int) $client_id;
        if (!Client::whereKey($clientId)->exists()) {
            return response()->json(['error' => 'Not found'], 404);
        }

        $cursor = $this->cursorFrom($request);

        // Free the session for the rest of the request; the stream never writes to it.
        $request->session()->save();

        $response = new StreamedResponse(function () use ($clientId, $cursor) {
            $this->stream($clientId, $cursor);
        });

        $response->headers->set('Content-Type', 'text/event-stream; charset=UTF-8');
        $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
        $response->headers->set('Connection', 'keep-alive');
        $response->headers->set('X-Accel-Buffering', 'no'); // nginx: do not buffer

        return $response;
    }

    /**
     * Last applied seq: the Last-Event-ID header (sent by the browser on an automatic
     * reconnect) or ?after= (sent by the page when it opens a new stream). When both
     * are present the larger wins, since both mean "already applied up to here".
     */
    private function cursorFrom(Request $request): ?int
    {
        $values = array_filter(
            [$request->header('Last-Event-ID'), $request->query('after')],
            fn ($v) => is_string($v) && $v !== '' && ctype_digit($v)
        );

        return $values ? max(array_map('intval', $values)) : null;
    }

    private function stream(int $clientId, ?int $cursor): void
    {
        if (!app()->runningUnitTests()) {
            // Send each event as soon as it is written.
            @ini_set('zlib.output_compression', '0');
            while (ob_get_level() > 0) {
                ob_end_flush();
            }
        }

        $this->write('retry: ' . (int) config('client_events.retry_ms', 2000) . "\n\n");

        if ($cursor === null) {
            // Read the seq before the state: a decision landing in between is
            // sent again as an event (harmless) instead of being missed.
            $cursor = $this->recorder->latestSeq($clientId);
            $client = Client::find($clientId);
            if (!$client) {
                return;
            }
            $status = ClientWaitStatus::resolve($client);
            $snapshot = [
                'seq' => $cursor,
                'status' => $status,
                'end_point' => $client->end_point,
            ];
            if ($status === ClientWaitStatus::REDIRECT) {
                $snapshot['redirect_url'] = ClientWaitStatus::redirectUrl($client);
            } elseif ($status === ClientWaitStatus::BLOCKED) {
                $snapshot['redirect_url'] = route('landing');
            }
            $this->event('snapshot', $cursor, $snapshot);
            if ($status !== ClientWaitStatus::WAITING) {
                return; // the page acts on it and stops listening
            }
        }

        // Identifiers for redirect URLs (id + national number); never sent on their own.
        $owner = Client::find($clientId);

        $deadline = microtime(true) + max(0, (int) config('client_events.stream_seconds', 25));
        $intervalUs = max(100, (int) config('client_events.check_interval_ms', 500)) * 1000;
        $heartbeat = max(1, (int) config('client_events.heartbeat_seconds', 15));
        $lastWrite = microtime(true);

        do {
            $decisions = ClientDecision::where('client_id', $clientId)
                ->where('seq', '>', $cursor)
                ->orderBy('seq')
                ->get();

            $terminal = false;
            foreach ($decisions as $decision) {
                $this->event('decision', $decision->seq, $decision->toStreamPayload($owner));
                $cursor = $decision->seq;
                $terminal = $terminal || $decision->status !== ClientWaitStatus::WAITING;
                $lastWrite = microtime(true);
            }
            if ($terminal || connection_aborted()) {
                return;
            }

            if (microtime(true) - $lastWrite >= $heartbeat) {
                $this->write(": ping\n\n");
                $lastWrite = microtime(true);
            }

            if (microtime(true) >= $deadline) {
                return;
            }
            usleep($intervalUs);
        } while (true);
    }

    private function event(string $name, int $id, array $data): void
    {
        $this->write("id: {$id}\nevent: {$name}\ndata: " . json_encode($data, JSON_UNESCAPED_UNICODE) . "\n\n");
    }

    private function write(string $chunk): void
    {
        echo $chunk;
        if (!app()->runningUnitTests()) {
            flush();
        }
    }
}
