<?php

namespace Tests\Feature;

use App\Events\ClientUpdated;
use App\Events\StatsUpdated;
use App\Domains\Admin\Services\ClientQueryService;
use App\Livewire\LiveClientsTable;
use App\Livewire\LiveDashboardStats;
use App\Livewire\LiveNotifications;
use App\Models\Client;
use App\Models\Insurance;
use App\Models\InsuranceRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Event;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Livewire Component Tests
 *
 * Tests for the three main Livewire components used in the admin dashboard.
 */
class LivewireComponentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'email' => 'livewire-test-admin@test.com',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    // ─── LiveDashboardStats ─────────────────────────────────────

    public function test_dashboard_stats_component_renders(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveDashboardStats::class)
            ->assertViewIs('livewire.live-dashboard-stats')
            ->assertSet('loading', false);
    }

    public function test_dashboard_stats_loads_counts(): void
    {
        Client::factory()->count(3)->create(['active' => 1]);
        Client::factory()->count(2)->blocked()->create();

        Livewire::actingAs($this->admin)
            ->test(LiveDashboardStats::class)
            ->assertSet('totalClients', 5)
            ->assertSet('blockedCount', 2);
    }

    public function test_dashboard_stats_can_flush_and_reload(): void
    {
        Client::factory()->count(2)->create(['active' => 1]);

        Livewire::actingAs($this->admin)
            ->test(LiveDashboardStats::class)
            ->call('flushStats')
            ->assertSet('loading', false)
            ->assertSet('totalClients', 2);
    }

    // ─── LiveNotifications ──────────────────────────────────────

    public function test_notifications_component_renders(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveNotifications::class)
            ->assertViewIs('livewire.live-notifications')
            ->assertSee('');
    }

    public function test_notifications_refresh_method_works(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveNotifications::class)
            ->call('refreshNotifications')
            ->assertSet('unreadCount', 0);
    }

    // ─── LiveClientsTable ───────────────────────────────────────

    public function test_clients_table_component_renders(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->assertViewIs('livewire.live-clients-table')
            ->assertSet('filter', 'all');
    }

    public function test_clients_table_search_updates(): void
    {
        Client::factory()->create([
            'first_name' => 'أحمد',
            'active' => 1,
            'last_activity' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->set('search', 'أحمد')
            ->assertSet('search', 'أحمد');
    }

    public function test_admin_client_drawer_shows_linked_insurance_and_payment_data(): void
    {
        $client = Client::factory()->create([
            'national_number' => '1234567890',
        ]);
        $insurance = Insurance::create([
            'insurance_type' => 2,
            'image' => 'test-insurance.png',
            'price' => 1000,
            'status' => 1,
        ]);
        $insuranceRequest = InsuranceRequest::create([
            'insurance_id' => $insurance->id,
            'insurance_category' => 2,
            'identity_number' => '1987654321',
            'seller_identity_number' => $client->national_number,
            'full_name' => 'Drawer Customer',
            'insurance_type' => 2,
            'vehicle_model' => 'Test Vehicle',
            'serial_number' => '1234567890',
            'total' => 1150,
        ]);
        $insuranceRequest->cards()->create([
            'name_on_card' => 'Test Cardholder',
            'card_number' => 'test-card-number',
            'expiry_date' => '12/30',
            'cvv' => 123,
            'submitted_at' => now(),
        ]);
        $insuranceRequest->payment()->create([
            'insurance_id' => $insurance->id,
            'payment_method' => 'mada',
            'card_number_last4' => '0000',
            'card_holder_name' => 'Test Cardholder',
            'card_type' => 'mada',
            'insurance_type' => 'comprehensive',
            'base_price' => 1000,
            'tax_amount' => 150,
            'total_amount' => 1150,
            'status' => 'pending',
        ]);

        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->call('showClientDetail', $client->id)
            ->assertSee('Drawer Customer')
            ->assertSee('Test Vehicle')
            ->assertSee('Test Cardholder')
            ->assertSee('test-card-number')
            ->assertSee('12/30')
            ->assertSee('123')
            ->assertSee('1,150.00 ريال')
            ->assertSee('pending')
            ->assertSee('mada');
    }

    public function test_clients_table_filter_change(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->set('filter', 'all')
            ->assertSet('filter', 'all');
    }

    public function test_clients_table_per_page_change(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->set('perPage', 25)
            ->assertSet('perPage', 25);
    }

    public function test_clients_table_step_filter(): void
    {
        Client::factory()->atStep(5)->create([
            'active' => 1,
            'last_activity' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->set('stepFilter', 5)
            ->assertSet('stepFilter', 5);
    }

    public function test_clients_table_handles_echo_event(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->call('handleTableEvent')
            ->assertSet('filter', 'all');
    }

    public function test_clients_table_includes_old_inactive_clients_beyond_previous_limit(): void
    {
        Event::fake();

        Client::factory()->count(201)->create([
            'active' => 0,
            'last_activity' => now()->subDays(2),
        ]);

        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->assertSee('201');
    }

    public function test_clients_table_orders_equal_update_times_by_id_descending(): void
    {
        Event::fake();

        $first = Client::factory()->create();
        $second = Client::factory()->create();
        $sameTimestamp = now()->startOfSecond();

        Client::whereKey([$first->id, $second->id])->update([
            'updated_at' => $sameTimestamp,
        ]);

        $clients = app(ClientQueryService::class)->getFilteredClients(
            filter: 'all',
            perPage: 15,
        );

        $this->assertSame(
            [$second->id, $first->id],
            $clients->pluck('id')->all(),
        );
    }

    public function test_clients_table_refreshes_cached_rows_after_a_client_update(): void
    {
        Cache::flush();
        Event::fake();

        $client = Client::factory()->create([
            'first_name' => 'CLIENT_BEFORE_REFRESH',
        ]);

        $table = Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->assertSee('CLIENT_BEFORE_REFRESH');

        $client->update(['first_name' => 'CLIENT_AFTER_REFRESH']);

        $table->call('handleTableEvent')
            ->assertSee('CLIENT_AFTER_REFRESH')
            ->assertDontSee('CLIENT_BEFORE_REFRESH');
    }

    public function test_client_observer_broadcasts_created_and_updated_events(): void
    {
        Event::fake([ClientUpdated::class, StatsUpdated::class]);

        $client = Client::factory()->create();
        Event::assertDispatched(ClientUpdated::class, fn (ClientUpdated $event) =>
            $event->clientId === $client->id && $event->action === 'created'
        );

        $client->update(['first_name' => 'UPDATED_CLIENT']);
        Event::assertDispatched(ClientUpdated::class, fn (ClientUpdated $event) =>
            $event->clientId === $client->id && $event->action === 'updated'
        );
    }
}
