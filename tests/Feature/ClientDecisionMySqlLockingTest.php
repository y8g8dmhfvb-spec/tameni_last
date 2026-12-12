<?php

namespace Tests\Feature;

use App\Domains\Customer\Models\ClientDecision;
use App\Domains\Customer\Services\ClientDecisionRecorder;
use App\Domains\Customer\Services\ClientWaitStatus;
use App\Models\Client;
use App\Models\InsuranceRequest;
use App\Models\User;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Database\Events\TransactionBeginning;
use Illuminate\Database\Events\TransactionRolledBack;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use PHPUnit\Framework\Attributes\Group;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/**
 * MySQL integration test for the ordered decision log (client_decisions).
 *
 * The SQLite concurrency test exercises the BEGIN IMMEDIATE branch of
 * ClientDecisionRecorder. This one runs the production branch: InnoDB row locks
 * (SELECT ... FOR UPDATE on the client) with real lock waits, lock-wait timeouts
 * (error 1205) and the recorder's retry loop, across separate OS processes.
 *
 * Opt-in, because it wipes the target database (migrate:fresh):
 *   TEST_MYSQL_DATABASE=tameni_test  (must contain "test")
 *   TEST_MYSQL_HOST=127.0.0.1 TEST_MYSQL_PORT=3306
 *   TEST_MYSQL_USERNAME=root TEST_MYSQL_PASSWORD=
 * Without TEST_MYSQL_DATABASE the tests are skipped. In CI they run in their own step
 * (group "mysql") that fails if any of them is skipped.
 */
#[Group('mysql')]
class ClientDecisionMySqlLockingTest extends TestCase
{
    private const ROUNDS = 3;            // 3 x (approve, reject, redirect) = 9 contending requests
    private const WORKER_LOCK_WAIT = 1;  // seconds a worker waits for the row lock before MySQL gives up (1205)
    private const HOLD_SECONDS = 2.5;    // how long the blocker keeps the client row locked
    private const MAX_ATTEMPTS = 8;      // mirrors ClientDecisionRecorder::MAX_ATTEMPTS
    private const CRITICAL_SECTION_PAUSE_MS = 100; // work between reading and writing the locked client

    private static bool $migrated = false;

    private string $resultsDir;

    protected function setUp(): void
    {
        parent::setUp();

        $database = (string) getenv('TEST_MYSQL_DATABASE');
        if ($database === '') {
            $this->markTestSkipped('Set TEST_MYSQL_DATABASE (and TEST_MYSQL_HOST/PORT/USERNAME/PASSWORD) to run the MySQL locking test.');
        }
        if (!str_contains(strtolower($database), 'test')) {
            $this->fail("TEST_MYSQL_DATABASE \"{$database}\" must contain \"test\": this test runs migrate:fresh on it.");
        }
        if (!extension_loaded('pdo_mysql') || !function_exists('pcntl_fork') || !function_exists('posix_kill')) {
            $this->markTestSkipped('pdo_mysql, pcntl and posix extensions are required.');
        }

        config([
            'database.connections.mysql.host' => getenv('TEST_MYSQL_HOST') ?: '127.0.0.1',
            'database.connections.mysql.port' => getenv('TEST_MYSQL_PORT') ?: '3306',
            'database.connections.mysql.database' => $database,
            'database.connections.mysql.username' => getenv('TEST_MYSQL_USERNAME') ?: 'root',
            'database.connections.mysql.password' => getenv('TEST_MYSQL_PASSWORD') ?: '',
            'database.connections.mysql.unix_socket' => '',
            'database.connections.mysql.url' => null,
            'database.default' => 'mysql',
            'client_events.stream_seconds' => 0,
        ]);
        DB::purge('mysql');

        try {
            DB::connection('mysql')->getPdo();
        } catch (\Throwable $e) {
            $this->markTestSkipped('MySQL is not reachable: ' . $e->getMessage());
        }

        if (!self::$migrated) {
            Artisan::call('migrate:fresh', ['--force' => true]);
            self::$migrated = true;
        }

        $this->resultsDir = sys_get_temp_dir() . '/mysql-decisions-' . uniqid();
        mkdir($this->resultsDir);
    }

    protected function tearDown(): void
    {
        DB::disconnect('mysql');
        if (isset($this->resultsDir)) {
            @array_map('unlink', glob($this->resultsDir . '/*') ?: []);
            @rmdir($this->resultsDir);
        }

        parent::tearDown();
    }

    /**
     * A blocker holds the client row lock while nine dashboard requests (approve, reject,
     * redirect) for that client fire at once. Every request first times out on the lock
     * (1205) and is retried by the recorder; once the lock is released they serialise on it.
     */
    public function test_contending_decisions_are_retried_after_lock_timeouts_and_stay_strictly_ordered(): void
    {
        [$admin, $client, $visitor] = $this->seedClient();
        $this->actingAs($admin);

        $jobs = [];
        $redirectTargets = [7, 8, 9];
        for ($round = 0; $round < self::ROUNDS; $round++) {
            $jobs[] = ['type' => 'approve_card', 'uri' => '/dashboard/approve-card', 'body' => []];
            $jobs[] = ['type' => 'reject_card', 'uri' => '/dashboard/reject-card', 'body' => []];
            $jobs[] = ['type' => 'redirect', 'uri' => '/dashboard/redirect-user', 'body' => ['end_point' => $redirectTargets[$round]]];
        }

        // Never carry an open MySQL handle across fork().
        DB::disconnect('mysql');

        $blocker = $this->forkBlocker($client->id, self::HOLD_SECONDS);
        $lockedAt = $this->waitForMarker('locked');

        $startAt = microtime(true) + 0.2; // all workers fire together while the row is still locked
        $this->assertLessThan($lockedAt + self::HOLD_SECONDS - 1, $startAt, 'workers must start while the lock is held');

        $pids = [];
        foreach ($jobs as $i => $job) {
            $pid = pcntl_fork();
            $this->assertNotSame(-1, $pid, 'fork failed');
            if ($pid === 0) {
                $this->runWorker($i, $job, $client->id, $visitor->id, $startAt);
            }
            $pids[] = $pid;
        }
        foreach ($pids as $pid) {
            pcntl_waitpid($pid, $status);
        }
        pcntl_waitpid($blocker, $status);

        $blockerResult = $this->readResult('blocker');
        $this->assertTrue($blockerResult['ok'], 'blocker: ' . ($blockerResult['error'] ?? ''));

        // ── Every request succeeded, and each one had to retry ────────
        $retried = 0;
        foreach (array_keys($jobs) as $i) {
            $r = $this->readResult((string) $i);
            $this->assertSame(200, $r['status'], "worker {$i} ({$jobs[$i]['type']}): " . ($r['body'] ?? ''));
            $this->assertGreaterThanOrEqual(1, $r['rollbacks'], "worker {$i} never hit the held lock");
            $this->assertLessThan(self::MAX_ATTEMPTS, $r['rollbacks'], "worker {$i} used up its retries");
            $this->assertGreaterThanOrEqual(1, $r['lock_timeouts'], "worker {$i} saw no lock-wait timeout");
            $retried += $r['rollbacks'];
        }
        $this->assertGreaterThanOrEqual(count($jobs), $retried);

        DB::purge('mysql');

        // ── Exactly one decision per request: retries never duplicated or lost one ──
        $decisions = ClientDecision::where('client_id', $client->id)->orderBy('seq')->get();
        $n = count($jobs);
        $this->assertCount($n, $decisions);
        $this->assertSame(range(1, $n), $decisions->pluck('seq')->all());
        $this->assertSame(
            ['approve_card' => self::ROUNDS, 'redirect' => self::ROUNDS, 'reject_card' => self::ROUNDS],
            collect($decisions->pluck('type'))->countBy()->sortKeys()->all()
        );

        // Rows were inserted in seq order (seq was allocated and committed under the lock).
        $this->assertSame($decisions->pluck('id')->sort()->values()->all(), $decisions->pluck('id')->all());
        $this->assertSame($decisions->sortBy('id')->pluck('seq')->values()->all(), range(1, $n));

        $this->assertReplayMatchesLog($decisions);
        $this->assertFinalStateMatchesLastDecision($client->id, $decisions);

        // ── The customer's stream delivers the same order ─────────────
        $body = $this->withSession(['current_client_id' => $client->id])
            ->get(route('client.decisionStream', ['client_id' => $client->id, 'after' => 0]))
            ->streamedContent();
        preg_match_all('/^id: (\d+)$/m', $body, $ids);
        $this->assertSame(array_map('strval', range(1, $n)), $ids[1]);

        // Resuming after any seq returns only the later decisions, still in order.
        $resumed = $this->withSession(['current_client_id' => $client->id])
            ->get(route('client.decisionStream', ['client_id' => $client->id, 'after' => 4]))
            ->streamedContent();
        preg_match_all('/^id: (\d+)$/m', $resumed, $later);
        $this->assertSame(array_map('strval', range(5, $n)), $later[1]);
    }

    /**
     * When the lock never frees, the recorder gives up after MAX_ATTEMPTS lock-wait timeouts.
     * None of those failed attempts may leave a client change or a decision row behind, and
     * the next decision once the lock is free takes seq 1.
     */
    public function test_exhausted_retries_leave_no_partial_decision_and_the_next_one_continues_the_sequence(): void
    {
        [, $client] = $this->seedClient();
        DB::disconnect('mysql');

        $blocker = $this->forkBlocker($client->id, 60); // killed below, long before 60s
        $this->waitForMarker('locked');

        DB::purge('mysql');
        DB::statement('SET SESSION innodb_lock_wait_timeout = ' . self::WORKER_LOCK_WAIT);
        [$begun, $rolledBack] = $this->countTransactions();

        $error = null;
        try {
            app(ClientDecisionRecorder::class)->record($client, ClientDecision::TYPE_REDIRECT, ['end_point' => 9]);
        } catch (QueryException $e) {
            $error = $e;
        }

        $this->assertNotNull($error, 'expected the recorder to give up while the row stays locked');
        $this->assertSame(1205, (int) ($error->errorInfo[1] ?? 0), $error->getMessage());
        $this->assertSame(self::MAX_ATTEMPTS, $begun(), 'one transaction per attempt');
        $this->assertSame(self::MAX_ATTEMPTS, $rolledBack(), 'every failed attempt rolled back');
        $this->assertSame(0, DB::transactionLevel());

        // Release the lock: killing the blocker drops its connection and InnoDB rolls it back.
        posix_kill($blocker, SIGKILL);
        pcntl_waitpid($blocker, $status);

        $fresh = Client::findOrFail($client->id);
        $this->assertSame(6, (int) $fresh->end_point, 'a failed attempt changed the client');
        $this->assertSame(0, ClientDecision::where('client_id', $client->id)->count(), 'a failed attempt left a decision');

        DB::statement('SET SESSION innodb_lock_wait_timeout = 10');
        $decision = app(ClientDecisionRecorder::class)->record($client, ClientDecision::TYPE_REDIRECT, ['end_point' => 9]);
        $this->assertSame(1, $decision->seq);
        $this->assertSame(9, (int) Client::findOrFail($client->id)->end_point);
    }

    /**
     * Errors that are not lock contention are not retried, and the client change made earlier
     * in the same attempt is rolled back with the failed decision insert.
     */
    public function test_non_concurrency_failure_is_not_retried_and_rolls_back_the_client_change(): void
    {
        [, $client] = $this->seedClient();
        $recorder = app(ClientDecisionRecorder::class);
        $recorder->record($client, ClientDecision::TYPE_REDIRECT, ['end_point' => 7]);

        [$begun, $rolledBack] = $this->countTransactions();
        $calls = 0;

        try {
            // strict mode: a type longer than VARCHAR(32) fails the decision INSERT,
            // after the client row was already updated in this transaction.
            $recorder->record($client, str_repeat('x', 40), function (Client $locked) use (&$calls) {
                $calls++;
                $locked->end_point = 9;
            });
            $this->fail('expected the decision insert to fail');
        } catch (QueryException $e) {
            $this->assertStringContainsString('Data too long', $e->getMessage());
        }

        $this->assertSame(1, $calls, 'a non-concurrency error must not be retried');
        $this->assertSame(1, $begun());
        $this->assertSame(1, $rolledBack());
        $this->assertSame(7, (int) Client::findOrFail($client->id)->end_point);
        $this->assertSame([1], ClientDecision::where('client_id', $client->id)->pluck('seq')->all());

        // The sequence continues without a gap.
        $next = $recorder->record($client, ClientDecision::TYPE_REDIRECT, ['end_point' => 8]);
        $this->assertSame(2, $next->seq);
    }

    // ── helpers ──────────────────────────────────────────────────────

    /** @return array{0: User, 1: Client, 2: InsuranceRequest} */
    private function seedClient(): array
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        foreach (['access-dashboard', 'dashboard-send-prompts', 'dashboard-manage-cards'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
        $admin = User::factory()->create(['email' => uniqid('lock-', true) . '@mysql-lock.test']);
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
            'applicant_name' => 'MySQL Lock Test',
            'full_name' => 'MySQL Lock Test',
            'phone' => $client->phone,
            'date_of_birth' => '1990-01-01',
            'insurance_type' => 1,
            'vehicle_model' => 'Camry',
            'request_status' => 'pending',
            'status' => 1,
        ]);

        return [$admin, $client, $visitor];
    }

    /** @return array{0: callable(): int, 1: callable(): int} */
    private function countTransactions(): array
    {
        $begun = 0;
        $rolledBack = 0;
        Event::listen(TransactionBeginning::class, function () use (&$begun) { $begun++; });
        Event::listen(TransactionRolledBack::class, function () use (&$rolledBack) { $rolledBack++; });

        return [
            function () use (&$begun) { return $begun; },
            function () use (&$rolledBack) { return $rolledBack; },
        ];
    }

    /** Child process that locks the client row (SELECT ... FOR UPDATE) for $seconds, then commits. */
    private function forkBlocker(int $clientId, float $seconds): int
    {
        $pid = pcntl_fork();
        $this->assertNotSame(-1, $pid, 'fork failed');
        if ($pid > 0) {
            return $pid;
        }

        $result = ['ok' => false, 'error' => null];
        try {
            DB::purge('mysql');
            $db = DB::connection('mysql');
            $db->beginTransaction();
            $db->select('SELECT id FROM clients WHERE id = ? FOR UPDATE', [$clientId]);
            file_put_contents("{$this->resultsDir}/locked.marker", (string) microtime(true));
            usleep((int) ($seconds * 1_000_000));
            $db->commit();
            $result['ok'] = true;
        } catch (\Throwable $e) {
            $result['error'] = get_class($e) . ': ' . $e->getMessage();
        }
        file_put_contents("{$this->resultsDir}/blocker.json", json_encode($result));
        posix_kill(getmypid(), SIGKILL);
        exit(0);
    }

    /** Runs in a forked process; never returns. */
    private function runWorker(int $index, array $job, int $clientId, int $visitorId, float $startAt): void
    {
        $result = ['status' => 0, 'body' => null, 'rollbacks' => 0, 'lock_timeouts' => 0];
        try {
            DB::purge('mysql');
            DB::connection('mysql')->statement('SET SESSION innodb_lock_wait_timeout = ' . self::WORKER_LOCK_WAIT);

            Event::listen(TransactionRolledBack::class, function () use (&$result) { $result['rollbacks']++; });

            // Widen the race: pause between reading the client inside the transaction and
            // writing it. With the row lock, other workers wait during this pause; without it
            // they read the same stale client and next seq, which the assertions below catch.
            DB::listen(function (QueryExecuted $query) {
                if ($query->connection->transactionLevel() > 0
                    && str_starts_with(strtolower($query->sql), 'select')
                    && str_contains($query->sql, 'from `clients`')) {
                    usleep(self::CRITICAL_SECTION_PAUSE_MS * 1000);
                }
            });

            while (microtime(true) < $startAt) {
                usleep(200);
            }

            $response = $this->withExceptionHandling()->postJson($job['uri'], array_merge([
                'visitor_id' => $visitorId,
                'client_id' => $clientId,
            ], $job['body']));

            $result['status'] = $response->getStatusCode();
            $result['body'] = substr((string) $response->getContent(), 0, 500);
            $result['lock_timeouts'] = $this->lockTimeoutsSeen();
        } catch (\Throwable $e) {
            $result['body'] = get_class($e) . ': ' . $e->getMessage();
        }

        file_put_contents("{$this->resultsDir}/{$index}.json", json_encode($result));
        posix_kill(getmypid(), SIGKILL);
        exit(0);
    }

    /** Lock-wait timeouts this connection has hit, from MySQL's own per-session counters. */
    private function lockTimeoutsSeen(): int
    {
        $row = DB::connection('mysql')->selectOne(
            "SELECT COALESCE(SUM(SUM_ERROR_RAISED), 0) AS n
             FROM performance_schema.events_errors_summary_by_thread_by_error
             WHERE THREAD_ID = PS_CURRENT_THREAD_ID() AND ERROR_NUMBER = 1205"
        );

        return (int) ($row->n ?? 0);
    }

    private function waitForMarker(string $name): float
    {
        $file = "{$this->resultsDir}/{$name}.marker";
        $deadline = microtime(true) + 15;
        while (!is_file($file) || filesize($file) === 0) {
            if (microtime(true) > $deadline) {
                $this->fail("{$name} marker never appeared: " . @file_get_contents("{$this->resultsDir}/blocker.json"));
            }
            usleep(10_000);
        }

        return (float) file_get_contents($file);
    }

    private function readResult(string $name): array
    {
        $file = "{$this->resultsDir}/{$name}.json";
        $this->assertFileExists($file, "{$name} wrote no result");

        return json_decode(file_get_contents($file), true);
    }

    private function assertReplayMatchesLog($decisions): void
    {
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
    }

    private function assertFinalStateMatchesLastDecision(int $clientId, $decisions): void
    {
        $final = Client::findOrFail($clientId);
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
        $this->assertSame($last->type !== 'reject_card', (bool) $final->can_proceed);
    }
}
