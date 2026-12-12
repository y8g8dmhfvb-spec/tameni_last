<?php

namespace Tests\Feature;

use App\Domains\Customer\Models\ClientDecision;
use App\Domains\Customer\Services\ClientWaitStatus;
use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/**
 * Real concurrency: separate OS processes (pcntl_fork) send approve, reject and
 * redirect for the SAME client at the same instant through the dashboard routes,
 * against one shared database file.
 *
 * Checks that:
 *  - every decision gets a distinct seq and the seqs are exactly 1..N (no gap, no duplicate);
 *  - replaying the decisions in seq order reproduces the status and end_point stored
 *    with each one (no two decisions interleaved);
 *  - the client's final state matches the decision with the highest seq;
 *  - the SSE stream delivers them in that same order.
 */
class ClientDecisionConcurrencyTest extends TestCase
{
    private const ROUNDS = 3; // 3 x (approve, reject, redirect) = 9 concurrent requests

    private string $dbPath;
    private string $resultsDir;

    protected function setUp(): void
    {
        parent::setUp();

        if (!function_exists('pcntl_fork') || !function_exists('posix_kill')) {
            $this->markTestSkipped('pcntl/posix extensions are required for the concurrency test.');
        }

        $this->dbPath = tempnam(sys_get_temp_dir(), 'decisions-db-');
        $this->resultsDir = sys_get_temp_dir() . '/decisions-results-' . uniqid();
        mkdir($this->resultsDir);

        // A file database every process can open (":memory:" is per process).
        config(['database.connections.sqlite.database' => $this->dbPath]);
        DB::purge('sqlite');
        Artisan::call('migrate:fresh', ['--force' => true]);

        config(['client_events.stream_seconds' => 0]);
    }

    protected function tearDown(): void
    {
        DB::disconnect('sqlite');
        @array_map('unlink', glob($this->resultsDir . '/*') ?: []);
        @rmdir($this->resultsDir);
        @unlink($this->dbPath);

        parent::tearDown();
    }

    public function test_concurrent_approve_reject_and_redirect_get_ordered_seqs_and_final_state_matches_last_decision(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        Permission::findOrCreate('access-dashboard', 'web');
        Permission::findOrCreate('dashboard-send-prompts', 'web');
        Permission::findOrCreate('dashboard-manage-cards', 'web');
        $admin = User::factory()->create();
        $admin->givePermissionTo(['access-dashboard', 'dashboard-send-prompts', 'dashboard-manage-cards']);

        $client = Client::factory()->create([
            'end_point' => 6,
            'verified_visa' => 0,
            'card_approval_status' => 'pending',
            'can_proceed' => false,
        ]);
        $visitor = InsuranceRequest::create([
            'insurance_category' => 1,
            'identity_number' => $client->national_number,
            'applicant_name' => 'Concurrency Test',
            'full_name' => 'Concurrency Test',
            'phone' => $client->phone,
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry',
            'request_status' => 'pending',
            'status' => 1,
        ]);
        $this->actingAs($admin);

        $jobs = [];
        $redirectTargets = [7, 8, 9];
        for ($round = 0; $round < self::ROUNDS; $round++) {
            $jobs[] = ['type' => 'approve_card', 'uri' => '/dashboard/approve-card', 'body' => []];
            $jobs[] = ['type' => 'reject_card', 'uri' => '/dashboard/reject-card', 'body' => []];
            $jobs[] = ['type' => 'redirect', 'uri' => '/dashboard/redirect-user', 'body' => ['end_point' => $redirectTargets[$round]]];
        }

        // Never carry an open SQLite handle across fork().
        DB::disconnect('sqlite');

        $startAt = microtime(true) + 0.5; // barrier: every child fires at the same instant
        $pids = [];
        foreach ($jobs as $i => $job) {
            $pid = pcntl_fork();
            $this->assertNotSame(-1, $pid, 'fork failed');

            if ($pid === 0) {
                $this->runChild($i, $job, $client->id, $visitor->id, $startAt);
            }
            $pids[] = $pid;
        }

        foreach ($pids as $pid) {
            pcntl_waitpid($pid, $status);
        }

        // ── Every request succeeded ───────────────────────────────────
        $results = [];
        foreach (array_keys($jobs) as $i) {
            $file = "{$this->resultsDir}/{$i}.json";
            $this->assertFileExists($file, "child {$i} wrote no result");
            $results[$i] = json_decode(file_get_contents($file), true);
            $this->assertSame(200, $results[$i]['status'], "child {$i} ({$jobs[$i]['type']}): " . ($results[$i]['body'] ?? ''));
        }

        DB::purge('sqlite');

        // ── Seqs are exactly 1..N, one per request ────────────────────
        $decisions = ClientDecision::where('client_id', $client->id)->orderBy('seq')->get();
        $n = count($jobs);
        $this->assertCount($n, $decisions);
        $this->assertSame(range(1, $n), $decisions->pluck('seq')->all());
        $this->assertSame(
            ['approve_card' => self::ROUNDS, 'redirect' => self::ROUNDS, 'reject_card' => self::ROUNDS],
            collect($decisions->pluck('type'))->countBy()->sortKeys()->all()
        );

        // ── Replaying in seq order reproduces what was stored with each decision ──
        $state = new Client();
        $state->forceFill(['end_point' => 6, 'verified_visa' => 0]);
        foreach ($decisions as $decision) {
            match ($decision->type) {
                'approve_card' => $state->verified_visa = 1,
                'reject_card' => $state->verified_visa = -1,
                'redirect' => $state->end_point = $decision->end_point,
            };
            $this->assertSame((int) $state->end_point, $decision->end_point, "seq {$decision->seq}: end_point");
            $this->assertSame(ClientWaitStatus::resolve($state), $decision->status, "seq {$decision->seq}: status");
        }

        // ── Final client state matches the decision with the highest seq ──
        $final = Client::findOrFail($client->id);
        $last = $decisions->last();
        $this->assertSame($last->end_point, (int) $final->end_point);
        $this->assertSame($last->status, ClientWaitStatus::resolve($final));

        $lastCard = $decisions->whereIn('type', ['approve_card', 'reject_card'])->last();
        if ($lastCard->type === 'approve_card') {
            $this->assertEquals(1, $final->verified_visa);
            $this->assertSame('approved', $final->card_approval_status);
        } else {
            $this->assertEquals(-1, $final->verified_visa);
            $this->assertSame('rejected', $final->card_approval_status);
        }
        // can_proceed is written by every decision: it follows the very last one.
        $this->assertSame($last->type !== 'reject_card', (bool) $final->can_proceed);

        // ── The customer's stream delivers the same order ─────────────
        $body = $this->withSession(['current_client_id' => $client->id])
            ->get(route('client.decisionStream', ['client_id' => $client->id, 'after' => 0]))
            ->streamedContent();
        preg_match_all('/^id: (\d+)$/m', $body, $ids);
        $this->assertSame(array_map('strval', range(1, $n)), $ids[1]);
    }

    /** Runs in the forked process; never returns. */
    private function runChild(int $index, array $job, int $clientId, int $visitorId, float $startAt): void
    {
        $result = ['status' => 0, 'body' => null];
        try {
            DB::purge('sqlite');
            // Wait for a lock held by another process instead of failing at once.
            DB::connection('sqlite')->statement('PRAGMA busy_timeout = 10000');

            while (microtime(true) < $startAt) {
                usleep(200);
            }

            $response = $this->postJson($job['uri'], array_merge([
                'visitor_id' => $visitorId,
                'client_id' => $clientId,
            ], $job['body']));

            $result = ['status' => $response->getStatusCode(), 'body' => substr((string) $response->getContent(), 0, 500)];
        } catch (\Throwable $e) {
            $result = ['status' => 0, 'body' => get_class($e) . ': ' . $e->getMessage()];
        }

        file_put_contents("{$this->resultsDir}/{$index}.json", json_encode($result));
        // Skip PHPUnit/Laravel shutdown handlers in the child.
        posix_kill(getmypid(), SIGKILL);
        exit(0);
    }
}
