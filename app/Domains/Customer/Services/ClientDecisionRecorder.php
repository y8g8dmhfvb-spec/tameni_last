<?php

namespace App\Domains\Customer\Services;

use App\Domains\Customer\Models\ClientDecision;
use App\Models\Client;
use Illuminate\Database\DetectsConcurrencyErrors;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

/**
 * Applies an operator decision to a client and appends it to the ordered
 * decision log in one transaction.
 *
 * The client row is locked (SELECT ... FOR UPDATE) while the next `seq` is
 * allocated, so two operators acting at the same moment get distinct,
 * strictly increasing sequence numbers and the stored client state always
 * matches the last decision in the log.
 */
class ClientDecisionRecorder
{
    /**
     * @param  array|callable(Client):void  $changes  attributes to update, or a callback that mutates the locked client
     */
    use DetectsConcurrencyErrors;

    /** Attempts when two writers collide (deadlock / busy database / duplicate seq). */
    private const MAX_ATTEMPTS = 8;

    /**
     * @param  array|callable(Client):void  $changes  attributes to update, or a callback that mutates the locked client
     */
    public function record(Client $client, string $type, array|callable $changes): ClientDecision
    {
        for ($attempt = 1; ; $attempt++) {
            try {
                return $this->inWriteTransaction(fn () => $this->apply($client, $type, $changes));
            } catch (\Throwable $e) {
                // Another writer won the race (deadlock, busy SQLite, or it took this seq
                // where row locks are not enforced). Back off with jitter and read again.
                $retryable = $e instanceof UniqueConstraintViolationException || $this->causedByConcurrencyError($e);
                if (!$retryable || $attempt >= self::MAX_ATTEMPTS) {
                    throw $e;
                }
                usleep(random_int(5, 20) * 1000 * $attempt);
            }
        }
    }

    /**
     * MySQL/PostgreSQL: a normal transaction; SELECT ... FOR UPDATE on the client row
     * serialises writers. SQLite ignores FOR UPDATE and a deferred transaction that
     * reads before it writes can deadlock, so there the transaction takes the write
     * lock up front (BEGIN IMMEDIATE) and other writers wait for it.
     */
    private function inWriteTransaction(callable $callback): ClientDecision
    {
        $connection = DB::connection();

        if ($connection->getDriverName() !== 'sqlite' || $connection->transactionLevel() > 0) {
            return $connection->transaction($callback);
        }

        $pdo = $connection->getPdo();
        $pdo->exec('BEGIN IMMEDIATE');
        try {
            $result = $callback();
            $pdo->exec('COMMIT');

            return $result;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->exec('ROLLBACK');
            }
            throw $e;
        }
    }

    private function apply(Client $client, string $type, array|callable $changes): ClientDecision
    {
        /** @var Client $locked */
        $locked = Client::whereKey($client->getKey())->lockForUpdate()->firstOrFail();

        if (is_callable($changes)) {
            $changes($locked);
        } else {
            $locked->forceFill($changes);
        }
        $locked->save();

        $seq = (int) ClientDecision::where('client_id', $locked->id)->max('seq') + 1;

        $decision = ClientDecision::create([
            'client_id' => $locked->id,
            'seq' => $seq,
            'type' => $type,
            'status' => ClientWaitStatus::resolve($locked),
            'end_point' => $locked->end_point,
            'target_step' => $locked->redirect_step,
        ]);

        $client->setRawAttributes($locked->getAttributes(), true);

        return $decision;
    }

    public function latestSeq(int $clientId): int
    {
        return (int) ClientDecision::where('client_id', $clientId)->max('seq');
    }
}
