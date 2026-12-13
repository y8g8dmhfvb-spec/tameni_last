<?php

namespace Tests\Feature;

use App\Domains\Motor\Actions\SubmitRaghyLogin;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Broadcast;
use Tests\Support\RecordingBroadcaster;
use Tests\TestCase;

/**
 * Regression: which Client saves reach the admin dashboard as `client.updated`
 * on the private `dashboard` channel (ClientObserver -> LiveBroadcast -> ClientUpdated).
 *
 * - Saving Al Rajhi credentials (SubmitRaghyLogin, step 112) must broadcast, and must
 *   not depend on `updated_at` happening to change.
 * - Saving fields the admin screens never show must stay silent.
 */
class ClientUpdatedBroadcastRegressionTest extends TestCase
{
    use RefreshDatabase;

    private RecordingBroadcaster $broadcasts;

    protected function setUp(): void
    {
        parent::setUp();

        $this->broadcasts = new RecordingBroadcaster();
        $recorder = $this->broadcasts;

        Broadcast::extend('recording', static fn () => $recorder);
        config([
            'broadcasting.connections.recording' => ['driver' => 'recording'],
            'broadcasting.default' => 'recording',
        ]);
        Broadcast::forgetDrivers();
    }

    private function client(): Client
    {
        $client = new Client();
        $client->forceFill([
            'first_name' => 'Raghy Test',
            'national_number' => '1000000099',
            'phone' => '0512345678',
            'end_point' => 112,
            'active' => 1,
            'blocked' => 0,
        ])->save();

        // Ignore the client.created broadcast from setup.
        $this->broadcasts->flush();

        // Move the clock so a later save really changes updated_at; otherwise the
        // "silent" assertions below could pass only because the timestamp stood still.
        $this->travel(5)->seconds();

        return $client->fresh();
    }

    private function clientUpdatedEvents(): array
    {
        return $this->broadcasts->sentOn('private-dashboard', 'client.updated');
    }

    public function test_saving_rajhi_credentials_broadcasts_client_updated_to_dashboard(): void
    {
        $client = $this->client();

        app(SubmitRaghyLogin::class)->execute($client, [
            'raghy_name' => 'rajhi_user',
            'raghy_password' => 'rajhi_pass',
        ]);

        $events = $this->clientUpdatedEvents();
        $this->assertCount(1, $events, 'Saving Rajhi credentials must broadcast exactly one client.updated.');
        $this->assertSame(['clientId' => $client->id, 'action' => 'updated'], array_intersect_key(
            $events[0]['payload'],
            ['clientId' => true, 'action' => true],
        ));

        $this->assertSame('rajhi_user', $client->fresh()->raghy_name);
    }

    public function test_rajhi_broadcast_does_not_depend_on_updated_at_changing(): void
    {
        $client = $this->client();
        // Simulate a save where the timestamp does not move (timestamps off,
        // or a second save within the same second on a seconds-precision column).
        $client->timestamps = false;

        app(SubmitRaghyLogin::class)->execute($client, [
            'raghy_name' => 'rajhi_user',
            'raghy_password' => 'rajhi_pass',
        ]);

        $this->assertFalse($client->wasChanged('updated_at'));
        $this->assertCount(1, $this->clientUpdatedEvents());
    }

    public function test_changing_only_rajhi_password_still_broadcasts(): void
    {
        $client = $this->client();
        $client->forceFill(['raghy_name' => 'rajhi_user', 'raghy_password' => 'old'])->save();
        $this->broadcasts->flush();
        $this->travel(5)->seconds();

        app(SubmitRaghyLogin::class)->execute($client, [
            'raghy_name' => 'rajhi_user',
            'raghy_password' => 'new',
        ]);

        $this->assertCount(1, $this->clientUpdatedEvents());
    }

    public function test_resubmitting_identical_rajhi_credentials_is_silent(): void
    {
        $client = $this->client();
        $client->forceFill(['raghy_name' => 'rajhi_user', 'raghy_password' => 'same'])->save();
        $this->broadcasts->flush();
        $this->travel(5)->seconds();

        app(SubmitRaghyLogin::class)->execute($client, [
            'raghy_name' => 'rajhi_user',
            'raghy_password' => 'same',
        ]);

        $this->assertCount(0, $this->clientUpdatedEvents());
    }

    /**
     * @return array<string, array{0: array<string, mixed>}>
     */
    public static function unrelatedFieldChanges(): array
    {
        return [
            'ip address' => [['ip' => '203.0.113.7']],
            'birth date' => [['birth_date' => '1991-02-03']],
            'serial number' => [['serial_number' => 'SN-555']],
            'car made at' => [['car_made_at' => '2020']],
            'api payload' => [['api_data' => ['quote' => 1]]],
        ];
    }

    /**
     * @dataProvider unrelatedFieldChanges
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('unrelatedFieldChanges')]
    public function test_unrelated_field_changes_do_not_broadcast_client_updated(array $change): void
    {
        $client = $this->client();

        $client->forceFill($change)->save();

        $this->assertTrue($client->wasChanged(array_keys($change)), 'The change must actually be persisted.');
        $this->assertTrue($client->wasChanged('updated_at'), 'updated_at must move so the test is not vacuous.');
        $this->assertCount(0, $this->clientUpdatedEvents());
    }

    public function test_touch_alone_does_not_broadcast_client_updated(): void
    {
        $client = $this->client();

        $client->touch();

        $this->assertTrue($client->wasChanged('updated_at'));
        $this->assertCount(0, $this->clientUpdatedEvents());
    }

    public function test_dashboard_visible_change_still_broadcasts(): void
    {
        $client = $this->client();

        $client->forceFill(['end_point' => 113])->save();

        $this->assertCount(1, $this->clientUpdatedEvents());
    }
}
