<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Feature;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

/**
 * Admin CRUD Tests
 *
 * Tests admin dashboard access, services, features, settings,
 * and client management operations including the refactored doEvent flow.
 */
class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $superAdmin;
    private User $viewer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $this->viewer = User::factory()->create([
            'role' => 'viewer',
            'is_active' => true,
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (['access-dashboard', 'manage-settings', 'manage-clients'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        $this->admin->givePermissionTo(['access-dashboard', 'manage-clients']);
        $this->superAdmin->givePermissionTo(['access-dashboard', 'manage-settings', 'manage-clients']);
        $this->viewer->givePermissionTo('access-dashboard');
    }

    // ─── Dashboard Access ───────────────────────────────────────

    public function test_admin_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_viewer_can_access_dashboard(): void
    {
        $response = $this->actingAs($this->viewer)->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect(route('super_admin.login'));
    }

    public function test_regular_user_cannot_access_dashboard(): void
    {
        $regularUser = User::factory()->create([
            'role' => 'user',
            'is_active' => true,
        ]);

        $response = $this->actingAs($regularUser)->get('/dashboard');
        $response->assertStatus(403);
    }

    // ─── Features CRUD ──────────────────────────────────────────

    public function test_admin_can_view_features_index(): void
    {
        Feature::factory()->count(3)->create();

        $response = $this->actingAs($this->admin)->get(route('features.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.features.index');
    }

    public function test_super_admin_can_create_feature(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('features.create'));
        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.features.create');
    }

    public function test_super_admin_can_store_feature(): void
    {
        $response = $this->actingAs($this->superAdmin)->post(route('features.store'), [
            'name' => 'ميزة تأمين جديدة',
        ]);

        $response->assertRedirect(route('features.index'));
        $this->assertDatabaseHas('features', ['name' => 'ميزة تأمين جديدة']);
    }

    public function test_super_admin_can_edit_feature(): void
    {
        $feature = Feature::factory()->create();

        $response = $this->actingAs($this->superAdmin)->get(route('features.edit', $feature));
        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.features.edit');
    }

    public function test_super_admin_can_update_feature(): void
    {
        $feature = Feature::factory()->create(['name' => 'القديمة']);

        $response = $this->actingAs($this->superAdmin)->put(route('features.update', $feature), [
            'name' => 'المحدثة',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('features', ['name' => 'المحدثة']);
    }

    public function test_super_admin_can_delete_feature(): void
    {
        $feature = Feature::factory()->create();

        $response = $this->actingAs($this->superAdmin)->delete(route('features.destroy', $feature));

        $response->assertRedirect();
        $this->assertDatabaseMissing('features', ['id' => $feature->id]);
    }

    // ─── Services CRUD ──────────────────────────────────────────

    public function test_admin_can_view_services_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('services.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.services.index');
    }

    public function test_super_admin_can_view_service_create(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('services.create'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.services.create');
    }

    public function test_super_admin_can_edit_service(): void
    {
        $service = Service::factory()->create();

        $response = $this->actingAs($this->superAdmin)->get(route('services.edit', $service));
        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.services.edit');
    }

    // ─── Settings ───────────────────────────────────────────────

    public function test_super_admin_can_view_settings(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('settings.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.settings.index');
    }

    public function test_admin_cannot_manage_settings(): void
    {
        $response = $this->actingAs($this->admin)->get(route('settings.index'));

        $response->assertStatus(403);
    }

    // ─── Client Management ──────────────────────────────────────

    public function test_admin_can_view_active_clients(): void
    {
        Client::factory()->count(3)->create([
            'active' => 1,
            'last_activity' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get(route('clients.activeClients'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.clients.active_index');
    }

    public function test_admin_can_view_inactive_clients(): void
    {
        $response = $this->actingAs($this->admin)->get(route('clients.index'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.clients.index');
    }

    public function test_admin_can_edit_client(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->admin)->get(route('clients.edit', $client));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.clients.edit');
    }

    public function test_admin_can_toggle_client_blocked(): void
    {
        $client = Client::factory()->create(['blocked' => 0]);

        $response = $this->actingAs($this->admin)->post(route('clients.blocked', $client));

        $response->assertRedirect(route('clients.activeClients'));
        $this->assertDatabaseHas('clients', ['id' => $client->id, 'blocked' => 1]);
    }

    public function test_admin_can_delete_client(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->admin)->delete(route('clients.destroy', $client));

        $response->assertRedirect(route('clients.activeClients'));
        $this->assertDatabaseMissing('clients', ['id' => $client->id]);
    }

    public function test_do_event_sets_otp_for_endpoint_5(): void
    {
        $client = Client::factory()->atStep(5)->create();

        $response = $this->actingAs($this->admin)->post(
            route('clients.doEvent', $client),
            ['otp_number' => '1234']
        );

        $response->assertRedirect(route('clients.activeClients'));
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'otp_number' => '1234',
        ]);
    }

    public function test_do_event_sets_stc_flag(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->admin)->post(
            route('clients.doEvent', $client),
            ['is_stc' => 1]
        );

        $response->assertRedirect(route('clients.activeClients'));
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'stc_a' => 1,
        ]);
    }

    public function test_do_event_confirms_endpoint_6_advances_to_7(): void
    {
        $client = Client::factory()->atStep(6)->create();

        $response = $this->actingAs($this->admin)->post(
            route('clients.doEvent', $client),
            ['confirmed' => 1]
        );

        $response->assertRedirect(route('clients.activeClients'));
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'end_point' => 7,
        ]);
    }

    public function test_do_event_rejects_endpoint_6_goes_back_to_5(): void
    {
        $client = Client::factory()->atStep(6)->create();

        $response = $this->actingAs($this->admin)->post(
            route('clients.doEvent', $client),
            ['confirmed' => 0]
        );

        $response->assertRedirect(route('clients.activeClients'));
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'end_point' => 5,
        ]);
    }

    public function test_do_event_confirms_endpoint_10_advances_to_11(): void
    {
        $client = Client::factory()->atStep(10)->create();

        $response = $this->actingAs($this->admin)->post(
            route('clients.doEvent', $client),
            ['confirmed' => 1]
        );

        $response->assertRedirect(route('clients.activeClients'));
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'end_point' => 11,
        ]);
    }

    // ─── Admin Control ──────────────────────────────────────────

    public function test_admin_can_view_admin_control(): void
    {
        $client = Client::factory()->create([
            'end_point' => 3,
            'card_approval_status' => 'pending',
            'reviewed_at' => null,
        ]);

        $response = $this->actingAs($this->admin)->get(route('clients.adminControl', $client));

        $response->assertStatus(200);
        $response->assertViewIs('admin.dashboard.clients.admin_control');
    }

    public function test_admin_can_approve_card(): void
    {
        $client = Client::factory()->create([
            'card_approval_status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post(
            route('clients.approveCard', $client),
            ['admin_notes' => 'تمت الموافقة']
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'card_approval_status' => 'approved',
            'can_proceed' => 1,
        ]);
    }

    public function test_admin_can_reject_card(): void
    {
        $client = Client::factory()->create([
            'card_approval_status' => 'pending',
        ]);

        $response = $this->actingAs($this->admin)->post(
            route('clients.rejectCard', $client),
            [
                'rejection_reason' => 'بطاقة غير صالحة',
                'admin_notes' => 'تم الرفض',
            ]
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'card_approval_status' => 'rejected',
            'can_proceed' => 0,
        ]);
    }

    public function test_admin_can_change_client_path(): void
    {
        $client = Client::factory()->atStep(3)->create();

        $response = $this->actingAs($this->admin)->post(
            route('clients.changeClientPath', $client),
            ['end_point' => 7, 'admin_notes' => 'نقل يدوي']
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'end_point' => 7,
        ]);
    }

    public function test_admin_can_toggle_client_status(): void
    {
        $client = Client::factory()->create(['active' => 1]);

        $response = $this->actingAs($this->admin)->post(route('clients.toggleStatus', $client));

        $response->assertRedirect();
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'active' => 0,
        ]);
    }

    public function test_admin_can_update_admin_notes(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->admin)->post(
            route('clients.updateAdminNotes', $client),
            ['admin_notes' => 'ملاحظات جديدة']
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('clients', [
            'id' => $client->id,
            'admin_notes' => 'ملاحظات جديدة',
        ]);
    }
}
