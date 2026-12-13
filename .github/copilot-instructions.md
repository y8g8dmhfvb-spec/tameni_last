---
applyTo: '**'
---

# Copilot Instructions — Motor Insurance Platform (Taminnn)

This file is the primary engineering guide for day-to-day development on the Motor Insurance Platform. It codifies the project's architectural and quality standards to prevent regressions, reduce technical debt, and keep behavior consistent across Controllers, Livewire 3 components, and Services.

**Scope:** Laravel app (Admin + Customer journey)  
**Audience:** All contributors (international team)  
**Language:** English only

---

## 1) Tech Stack

Backend is **Laravel 12** with **PHP 8.2+** (CI and production target PHP 8.3).  
Frontend uses **Blade + Livewire 3.2** and **Vite 7.3.1**.  
Admin UI is **Tabler 1.4.0**. **Metronic is not allowed.**  
Styling uses **TailwindCSS 3.1**; **Alpine.js 3.4.2** is allowed for UI-only behavior (no AJAX).  
Real-time layer uses **Laravel Reverb 1.7**; auth tokens use **Sanctum 3.3**.

Reference versions and dependencies in:
- [composer.json](composer.json)
- [package.json](package.json)
- [vite.config.js](vite.config.js)

---

## 2) Architecture Patterns

The default pattern is **"thin orchestration at edges, business logic in the core"**.

Controllers and Livewire components **orchestrate** requests, validation, authorization, and responses. Business rules and integrations live in **Services** and/or **Domain Actions**. Avoid "fat" controllers and "smart" views.

**Existing examples to follow (DDD Services):**
- [app/Domains/Admin/Services/ClientMutationService.php](app/Domains/Admin/Services/ClientMutationService.php) — admin client management
- [app/Domains/Admin/Services/DashboardStatsService.php](app/Domains/Admin/Services/DashboardStatsService.php) — cached dashboard stats
- [app/Domains/Payment/Services/PaymentFlowService.php](app/Domains/Payment/Services/PaymentFlowService.php) — payment journey
- [app/Domains/Motor/Services/StepOrchestrator.php](app/Domains/Motor/Services/StepOrchestrator.php) — quote wizard orchestration

**Current DDD organization (implemented):**
```
app/Domains/Motor/       (quote journey, 12-step wizard, violations)
app/Domains/Payment/     (payment flow, DTOs, events/listeners)
app/Domains/Admin/       (dashboard stats, client management, notifications)
app/Domains/Customer/    (registration, identity verification)
app/Domains/Pricing/     (pricing engine — future)
app/Infrastructure/      (external API integrations)
```

**Action pattern recommendation:**
```
app/Domains/{Domain}/Actions/*           - Single-use application operations
app/Domains/{Domain}/Http/Controllers/*  - Minimal orchestration
```

---

## 3) Service Layer Guidelines (Highest Priority)

A Service encapsulates a coherent domain concern and exposes a small, stable API. Prefer one service per concern (Payment, Quote, Integration, Notification, Stats).

**Always use Dependency Injection.** Never instantiate services with `new`.

**Example (DI via constructor):**
```php
<?php
namespace App\Http\Controllers;

use App\Services\PaymentService;

final class PaymentController
{
    public function __construct(private PaymentService $payments) {}

    public function store(PaymentRequest $request)
    {
        $result = $this->payments->processPayment(
            client: $request->client(),
            data: $request->validated()
        );
        
        return $result->success 
            ? redirect()->route('success')
            : back()->withErrors($result->errors);
    }
}
```

**Service structure:**
```php
// app/Services/PaymentService.php
class PaymentService
{
    public function __construct(
        private PaymentGatewayService $gateway,
        private ClientService $clients
    ) {}

    public function processPayment(Client $client, array $data): PaymentResult
    {
        return DB::transaction(function () use ($client, $data) {
            $transaction = $this->gateway->charge($data['amount']);
            $this->clients->updatePaymentStatus($client, $transaction);
            return new PaymentResult(success: true, transaction: $transaction);
        });
    }
}
```

**Cache strategy (follow StatsService pattern):**
```php
public function getDashboardStats(): array
{
    return Cache::remember('dashboard.stats', 60, function () {
        return [
            'total' => Client::count(),
            'active' => Client::where('active', true)->count(),
            // ...
        ];
    });
}
```

**DB transactions:** Wrap mutations in `DB::transaction()` like [app/Http/Controllers/Dashboard/ServiceController.php](app/Http/Controllers/Dashboard/ServiceController.php).

---

## 4) Livewire 3 Patterns

Use Livewire 3 for interactive UI. Avoid jQuery and manual AJAX.

**Real-time updates pattern:**
```php
use Livewire\Attributes\On;

class LiveDashboardStats extends Component
{
    public int $activeCount = 0;

    #[On('echo-private:dashboard,stats.updated')]
    public function refreshStats(): void
    {
        $this->activeCount = Client::where('active', true)->count();
    }

    public function render()
    {
        return view('livewire.live-dashboard-stats');
    }
}
```

**WebSocket primary + polling fallback:**
```blade
<div wire:poll.30s>
    {{-- Polls every 30s if WebSocket drops --}}
    @livewire('live-dashboard-stats')
</div>
```

**Modern syntax (use these):**
- `wire:model.live` — Real-time binding
- `wire:confirm="Are you sure?"` — Confirmation dialogs
- `wire:navigate` — SPA-like navigation
- `#[Lazy]` attribute — Lazy load heavy components

**Component organization:**
- Keep components focused, under 200 lines
- Move complex logic to Services
- Reference: [app/Livewire/LiveClientsTable.php](app/Livewire/LiveClientsTable.php)

**Broadcasting with Laravel Reverb:**
```php
// In Service or Action:
broadcast(new StatsUpdated($data))->toOthers();

// In Livewire component:
#[On('echo-private:dashboard,stats.updated')]
public function handleUpdate($data) { /* ... */ }
```

---

## 5) Controller Guidelines

Controllers must be **thin orchestrators**. Max 100-150 lines per controller.

**Pattern:** Controller receives request → Calls service/action → Returns view

**Example refactor:**
```php
// ❌ BAD: Fat controller with business logic inline
public function processPayment(Request $request)
{
    // 500 lines of payment logic, API calls, validation...
}

// ✅ GOOD: Thin controller
public function processPayment(PaymentRequest $request, PaymentService $payments)
{
    $result = $payments->processPayment(
        client: Client::findOrFail($request->client_id),
        data: $request->validated()
    );
    
    return $result->success
        ? redirect()->route('payment.success')
        : back()->withErrors($result->errors);
}
```

**Use Form Requests for validation:**
Reference existing pattern: [app/Http/Requests/StepOneRequest.php](app/Http/Requests/StepOneRequest.php) through [app/Http/Requests/StepElevenRequest.php](app/Http/Requests/StepElevenRequest.php).

```php
// app/Http/Requests/PaymentRequest.php
class PaymentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'client_id' => 'required|exists:clients,id',
            'amount' => 'required|numeric|min:100',
        ];
    }

    public function messages(): array
    {
        return [
            'amount.min' => 'المبلغ يجب أن يكون 100 ريال على الأقل',
        ];
    }
}
```

**No business logic, API calls, or complex calculations in controllers.**

---

## 6) Security & Authorization

**Gates (defined in [AuthServiceProvider.php](app/Providers/AuthServiceProvider.php)):**
- `access-dashboard` — Admin/viewer dashboard access
- `manage-users` — Super admin only
- `manage-clients` — Admin & super admin
- `manage-settings` — Super admin only
- `clear-cache` — Admin & super admin
- `view-only` — Viewer role

**When to check:**
- **Middleware for routes:** `->middleware('can:access-dashboard')`
- **Gates in Blade:**` @can('manage-clients') ... @endcan`
- **Policies for models:** `->authorize('update', $client);`

**Roles:**
```php
'super_admin' => Full control
'admin'       => Manage clients/services
'viewer'      => Read-only access
'user'        => Default (no dashboard access)
```

**User model helpers:**
```php
$user->hasRole('admin')
$user->isSuperAdmin()
$user->canAccessDashboard()
```

**CSRF Protection:**
- All forms include `@csrf` directive
- AJAX requests pass token via meta tag

**Rate Limiting:**
- Auth endpoints: `throttle:5,1` (5 requests/minute)
- API endpoints: `throttle:60,1` (60 requests/minute)

**Security headers** via [AdminSecurityHeaders](app/Http/Middleware/AdminSecurityHeaders.php) middleware:
```php
'X-Frame-Options' => 'DENY'
'X-Content-Type-Options' => 'nosniff'
'Referrer-Policy' => 'no-referrer-when-downgrade'
// + Content Security Policy (CSP)
```

**Session config** in [config/session.php](config/session.php), driven by env:
- `SESSION_LIFETIME` (minutes)
- `SESSION_SECURE_COOKIE=true` in production (HTTPS only)
- `SESSION_SAME_SITE` (default `lax`)
Admin IP allowlist: `ADMIN_ALLOW_IPS` in [config/admin.php](config/admin.php), applied to the Filament panel and legacy admin routes.

---

## 7) API Integration Patterns

Abstract external APIs into dedicated services. Never put API calls directly in controllers.

**Pattern:**
```php
// app/Services/Integrations/NafethIntegrationService.php
class NafethIntegrationService
{
    public function __construct(private HttpClient $http) {}

    public function verifyIdentity(string $nationalId): VerificationResult
    {
        try {
            $response = retry(3, fn() => $this->http->post('/verify', [
                'national_id' => $nationalId,
            ]), 1000);

            return VerificationResult::success($response->json());
            
        } catch (RequestException $e) {
            Log::error('Nafeth verification failed', [
                'national_id' => $nationalId,
                'error' => $e->getMessage(),
            ]);
            
            return VerificationResult::failure('Verification service unavailable');
        }
    }
}
```

**Recommended services to create:**
- `app/Services/Integrations/NafethIntegrationService.php`
- `app/Services/Integrations/TabbyIntegrationService.php`
- `app/Services/Integrations/PaymentGatewayService.php`

**Error handling:**
- Catch HTTP exceptions, log failures
- Return Result objects (not throwing exceptions to controller)
- Use `retry(3, fn() => ...)` for transient failures

**Configuration:**
- Store API keys in `.env`
- Timeout/retry config in `config/services.php`

**Testing:**
Mock external APIs using `Http::fake()`:
```php
Http::fake([
    'nafeth.sa/*' => Http::response(['verified' => true], 200),
]);
```

---

## 8) RTL & Localization

Keep `dir="rtl"` for Arabic-primary application.

**Avoid hardcoded left/right:**
```blade
{{-- ❌ BAD --}}
<div class="ml-4 text-left">

{{-- ✅ GOOD (use start/end) --}}
<div class="ms-4 text-start">
```

**TailwindCSS RTL classes:**
- `ms-4` (margin-start) instead of `ml-4`
- `me-4` (margin-end) instead of `mr-4`
- `text-start` instead of `text-left`

**Current state:**
- Hardcoded Arabic in views
- Form validation messages in Arabic ([app/Http/Requests/](app/Http/Requests/))

**Future recommendation:**
Migrate to Laravel translation files:
```
lang/ar/validation.php
lang/ar/messages.php
lang/en/validation.php
```

---

## 9) Testing & Quality Standards

**Required coverage:**
- Feature tests for critical flows (12-step journey, admin approval)
- Unit tests for Services and Actions

**Pattern:**
```php
// tests/Feature/Motor/QuoteJourneyTest.php
class QuoteJourneyTest extends TestCase
{
    public function test_user_can_complete_step_one(): void
    {
        $response = $this->post('/step/1', [
            'national_number' => '1234567890',
            'first_name' => 'أحمد',
        ]);

        $response->assertRedirect('/step/2');
        $this->assertDatabaseHas('clients', [
            'national_number' => '1234567890',
        ]);
    }
}
```

**Tools available:**
- PHPUnit configured in [phpunit.xml](phpunit.xml)
- Larastan for static analysis
- Laravel Debugbar (dev only)

**Minimum coverage:**
- All Services (100%)
- Controllers (orchestration verification)
- Critical business logic

**Reference:** Testing checklist is covered in `DOCUMENTATION.md`.

---

## 10) Database & Eloquent Best Practices

**Eager loading (prevent N+1):**
```php
// ❌ BAD: N+1 queries
$clients = Client::all();
foreach ($clients as $client) {
    echo $client->service->name; // Query per iteration
}

// ✅ GOOD: Single query
$clients = Client::with('service', 'mobileCompany')->get();
```

**Relationships** (reference [Client model](app/Models/Client.php)):
```php
public function service(): BelongsTo
{
    return $this->belongsTo(Service::class);
}

public function mobileCompany(): BelongsTo
{
    return $this->belongsTo(MobileCompany::class, 'network_id');
}
```

**Indexing:**
Performance-critical columns indexed in [database/migrations/2026_02_09_200000_add_performance_indexes.php](database/migrations/2026_02_09_200000_add_performance_indexes.php).

**Query optimization:**
```php
// ✅ Select only needed columns
Client::select('id', 'national_number', 'first_name')->get();
```

**Enums over constants:**
```php
// ❌ BAD: Old style in bootstrap/constants.php
define('TAMEEB_DD_ELGHER', 1);
define('TAMEEB_SHAMEL', 2);

// ✅ GOOD: PHP 8.1 enums
enum InsuranceType: int
{
    case TPL = 1;
    case COMPREHENSIVE = 2;

    public function label(): string
    {
        return match($this) {
            self::TPL => 'تأمين ضد الغير',
            self::COMPREHENSIVE => 'تأمين شامل',
        };
    }
}
```

---

## 11) Additional Best Practices

**Asset bundling:**
- Use Vite (configured in [vite.config.js](vite.config.js))
- `@vite(['resources/css/app.css', 'resources/js/app.js'])`

**Blade components over partials:**
```blade
{{-- ✅ Component --}}
<x-alert type="success" message="{{ $message }}" />

{{-- ❌ Partial --}}
@include('partials.alert', ['type' => 'success'])
```

**Queue long-running tasks:**
```php
// Email, SMS, API calls should be queued
dispatch(new SendPolicyEmail($client));
```

**Logging:**
Log diagnostic data for debugging:
```php
Log::info('Payment processed', [
    'client_id' => $client->id,
    'amount' => $amount,
    'transaction_id' => $transaction->id,
]);
```

**Environment-specific behavior:**
```php
if (app()->environment('production')) {
    // Production-only logic
}
```

---

## 12) Anti-Patterns to Avoid

**❌ Fat controllers (these were refactored — do not reintroduce):**
- Old `NewProcessController.php` was 970 lines → replaced by [PaymentFlowController.php](app/Domains/Payment/Http/Controllers/PaymentFlowController.php) (83 lines)
- Old `StepController.php` was 489 lines → replaced by [QuoteController.php](app/Domains/Motor/Http/Controllers/QuoteController.php) with domain Actions

**❌ Business logic in routes or views**

**❌ Direct service instantiation:**
```php
// ❌ BAD
$service = new PaymentService();

// ✅ GOOD (DI)
public function __construct(private PaymentService $service) {}
```

**❌ Session for business state:**
Store in database, not session.

**❌ Magic numbers:**
```php
// ❌ BAD
if ($client->end_point === 12) { ... }

// ✅ GOOD
if ($client->end_point === QuoteStep::FINAL_CONFIRMATION) { ... }
```

**❌ Old PHP patterns:**
- `define()` — Use enums
- Array configs — Use DTOs/Value Objects

**❌ jQuery + manual AJAX:**
Use Livewire instead.

**❌ Unindexed database queries:**
Check Debugbar query count and add indexes for large tables.

---

**Last updated:** February 13, 2026
