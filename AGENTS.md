# AGENTS.md — Development & Architecture Guide for AI Agents

Welcome to the **Taminkom (BCare KSA)** vehicle insurance platform. This guide provides AI coding agents and developers with a clear architectural overview, WebSocket channel specifications, code conventions, and mandatory verification commands.

---

## 1. Stack & Architecture Overview

- **Backend Framework:** Laravel 12 (PHP 8.3), legacy (non-slim) app structure: app/Http/Kernel.php and app/Console/Kernel.php remain the entry points
- **Administration & Ops:** Filament v3 (Unified Admin Panel)
- **Real-time Engine:** Laravel Reverb (Standalone WebSocket Server on port 8080)
- **WebSocket Client:** Laravel Echo (`resources/js/echo.js`)
- **Frontend / Assets:** Blade, Tailwind CSS, Vite Plus
- **Database:** MySQL in production, SQLite in testing/CI

---

## 2. Directory Structure & Key Modules

```
app/
├── Events/
│   └── LiveBroadcast.php                # Central Reverb broadcast event
├── Filament/
│   ├── Pages/
│   │   └── LiveMonitor.php              # Real-time operations room
│   └── Resources/
│       └── InsuranceRequestResource.php # Insurance quote requests management
├── Http/
│   ├── Controllers/
│   │   ├── Frontend/
│   │   │   ├── HomePageFrontendController.php  # Lean 29-line coordinator
│   │   │   └── Concerns/                       # Modular domain traits:
│   │   │       ├── HandlesInsuranceQuotes.php
│   │   │       ├── HandlesPaymentProcessing.php
│   │   │       ├── HandlesInsuranceVerification.php
│   │   │       ├── HandlesApprovalFlow.php
│   │   │       └── HandlesSupportTickets.php
│   │   └── Dashboard/
│   │       └── ReferenceDashboardController.php # Central operator mutation actions
│   └── Requests/Frontend/                      # Form validation requests
├── Models/
│   ├── Client.php                       # Customer session & live status
│   ├── InsuranceRequest.php             # Quote request & insurance data
│   ├── Insurance.php                    # Insurance company pricing policies
│   └── SupportTicket.php                # Error tracking & ticket capture
├── Observers/
│   ├── ClientObserver.php               # Dispatches live updates on state change
│   └── InsuranceRequestObserver.php     # Dispatches quote & card updates
└── Services/
    ├── ClientMutationService.php        # Row-locked DB mutations for operator actions
    └── InsurancePricingService.php      # Quotation, discount, and VAT calculations
```

---

## 3. Real-Time WebSocket Architecture (Reverb & Echo)

### Channels (`routes/channels.php`)
1. **`private-customer.{id}`**:
   - **Audience:** Customer's browser / active wizard session.
   - **Events:** Status updates, remote redirects (`end_point`), OTP prompts, Nafath authorization, card approval/rejection.
   - **Auth:** Only via `POST /broadcasting/visitor-auth`; the id comes exclusively from the server session (`current_client_id`), never from request input. Admins do not subscribe to it.
2. **`private-dashboard`**:
   - **Audience:** Operators and administrators.
   - **Events:** Live card arrivals, customer step transitions, form submissions.
   - **Auth:** `POST /broadcasting/auth`. An *active* super admin (`Admin::canAccessSuperAdmin()`: status = 1, type = 1) or a web user with `access-dashboard`. A disabled or non-super admin session is refused and never elevates a web user.
3. **`private-admin.live`**:
   - **Audience:** Live traffic monitor.
   - **Events:** Active visitor pings, heartbeat, online/offline transitions.
   - **Auth:** Same rule as `private-dashboard` (shared callback in `routes/channels.php`).
4. **`private-client.{sid}`**: anonymous visitor, via `/broadcasting/visitor-auth` with the encrypted HttpOnly `bcare_vid` cookie.

No event may broadcast on a public `Channel`: public channels are joined with the app key alone (shipped in the JS bundle). `tests/Feature/ReverbAuthSecurityTest.php` enforces this.

### Mutation Pipeline
All operator commands pass through `ClientMutationService::applyLocked` with row-level locking (`SELECT ... FOR UPDATE`) to prevent race conditions, then trigger `LiveBroadcast` over Reverb.

---

## 4. Verification Commands (Mandatory Before PR / Commit)

Every coding agent must run these checks before submitting or proposing code changes:

```bash
# 1. Controller & Route Compatibility Suite (Checks all 43 methods, routes, container resolution, pricing)
npm run test:controller
# or: php tests/compatibility/verify-controller.php

# 2. Reverb & Echo E2E WebSocket Suite
npm run test:reverb

# 2b. Channel authorization over HTTP (guests, visitors, customers, roles, IDOR)
vendor/bin/phpunit --testdox

# 3. Project-wide PHP Syntax Linting
find app bootstrap config database routes tests -name '*.php' -print0 | xargs -0 -n1 -P4 php -l

# 4. Route Integrity & Cache Verification
php artisan route:list
php artisan route:cache && php artisan route:clear

# 5. Database Migration Verification
php artisan migrate:status
```

---

## 5. Agent Rules & Boundaries

1. **Preserve Route & Controller Contracts:**
   - Do not alter public method signatures in `HomePageFrontendController` or its concerns without explicit instruction.
   - Keep route names intact (`welcome`, `paymentForm`, `cardOwnership`, `nafathLogin`, etc.).
2. **Unified State Management:**
   - Always route operator mutations through `ClientMutationService` to maintain real-time broadcasting and audit logs.
   - Avoid creating disparate SSE, long-polling, or ad-hoc Pusher channels; Reverb and Echo are the single source of truth.
3. **Security & Secrets:**
   - Never log plain card numbers, CVVs, or Nafath credentials in plain text.
   - Never commit `.env` or production credentials. Deployment is strictly gated behind CI secrets.
