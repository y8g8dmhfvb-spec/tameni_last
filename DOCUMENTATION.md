# Taminnn — Motor Insurance Platform

## Overview

**Taminnn** is a motor insurance quoting and purchasing platform for the Saudi Arabian market. It provides a 12-step wizard for customers to get insurance quotes from 15+ providers and an admin dashboard for managing clients, services, and approvals.

**Tech Stack:** Laravel 10.50 · PHP 8.1+ · Livewire 3.2 · Vite 7.3 · TailwindCSS 3.1 · Alpine.js 3.4 · Laravel Reverb (WebSocket) · Redis

---

## Quick Start

```bash
# Install dependencies
composer install
npm install

# Configure environment
cp .env.example .env
php artisan key:generate

# Run migrations and seed
php artisan migrate
php artisan db:seed

# Build frontend assets
npm run build        # Production
npm run dev          # Development (with HMR)

# Start the application
php artisan serve
```

Set `SEED_USER_PASSWORD` in `.env` before running the default database seeder. To create admin dashboard accounts, set `ADMIN_SUPER_PASSWORD`, `ADMIN_MANAGER_PASSWORD`, and `ADMIN_VIEWER_PASSWORD`, then run `php artisan db:seed --class=AdminUserSeeder`. Never use shared or default passwords.

---

## Architecture

The project follows **Domain-Driven Design (DDD)** with thin controllers and service-layer business logic.

### Domain Structure

```
app/Domains/
├── Motor/           ← 12-step quote wizard (core business flow)
│   ├── Actions/     ← 13 step actions (SubmitStepOne..SubmitStepTwelve, etc.)
│   ├── Services/    ← StepOrchestrator (client resolution)
│   ├── Http/Controllers/  ← QuoteController, ViolationController
│   ├── DTOs/        ← StepData, ViolationData, QuoteResult
│   └── Events/      ← QuoteStepCompleted
│
├── Payment/         ← Payment processing flow
│   ├── Actions/     ← ProcessPayment
│   ├── Services/    ← PaymentFlowService
│   ├── Http/Controllers/  ← PaymentFlowController
│   ├── DTOs/        ← PaymentRequestDTO, PaymentResponseDTO
│   └── Events/      ← CardSubmitted, PaymentCompleted, PaymentFailed
│
├── Admin/           ← Admin dashboard and client management
│   ├── Services/    ← ClientMutationService, DashboardStatsService, AdminUtilityService
│   ├── Http/Controllers/  ← AdminUtilityController, ClientMonitorController, NotificationController
│   └── Notifications/     ← AdminAlertNotification
│
├── Customer/        ← Customer registration and identity verification
│   ├── Actions/     ← RegisterClient
│   ├── Http/Controllers/  ← RegistrationController
│   ├── DTOs/        ← RegistrationData
│   └── Events/      ← ClientRegistered, OtpSubmitted
│
├── Pricing/         ← Insurance pricing engine (stub — future)
│   └── DTOs/        ← PremiumQuote, PricingFactors
│
app/Infrastructure/
└── Integrations/    ← External API adapters
    ├── Contracts/   ← PaymentGateway, IdentityVerifier interfaces
    └── Adapters/    ← HyperpayAdapter, NafethAdapter
```

### Core Enums

```
app/Core/Support/Enums/
├── InsuranceType.php   ← TPL (1), COMPREHENSIVE (2)
├── QuoteStep.php       ← Step constants (IDENTITY..FINAL_CONFIRMATION)
└── MobileNetwork.php   ← STC (1), MOBILY (2), ZAIN (3)
```

### Key Models

| Model | Table | Purpose |
|-------|-------|---------|
| `Client` | `clients` | Insurance applicant (core entity) |
| `Service` | `services` | Insurance provider (15 companies) |
| `Feature` | `features` | Insurance features (type-specific) |
| `Addon` | `addons` | Optional insurance add-ons |
| `Notification` | `notifications` | System notifications |
| `ClientSession` | `sessions_clints` | Visitor session tracking |
| `MobileCompany` | `mobile_companies` | Mobile network operators |
| `User` | `users` | Admin/dashboard users |

---

## 12-Step Insurance Quote Wizard

| Step | Route | Action | Description |
|------|-------|--------|-------------|
| 1 | `/1/{id}/{nn}` | `SubmitStepOne` | National ID & identity |
| 2 | `/2/{id}/{nn}` | `SubmitStepTwo` | Vehicle & contact info |
| — | `/search-offers/...` | — | Loading page (search providers) |
| 3 | `/3/{id}/{nn}` | `SubmitStepThree` | Select insurance provider |
| 4 | `/4/{id}/{nn}` | `SubmitStepFour` | Price confirmation |
| 5 | `/5/{id}/{nn}` | `SubmitStepFive` | Visa/card info |
| 6 | `/6/{id}/{nn}` | `SubmitStepSix` | Additional details |
| 7 | `/7/{id}/{nn}` | `SubmitStepSeven` | Violations check |
| 8 | `/8/{id}/{nn}` | `SubmitStepEight` | OTP verification |
| 9 | `/9/{id}/{nn}` | `SubmitStepNine` | Confirmation |
| 10 | `/10/{id}/{nn}` | `SubmitStepTen` | Second OTP |
| — | `/stc-check/10/...` | — | STC network verification |
| 11 | `/11/{id}/{nn}` | `SubmitStepEleven` | Final checks |
| 12 | `/12/{id}/{nn}` | `SubmitStepTwelve` | Completion |

---

## Admin Dashboard

### Controllers (under `app/Http/Controllers/Dashboard/`)

| Controller | Lines | Purpose |
|------------|-------|---------|
| `ClientController` | ~65 | Client listing + basic CRUD |
| `ClientEventController` | ~65 | Event workflows (OTP/STC/Nafaz) |
| `ClientAdminController` | ~170 | Admin control panel, approvals, bulk ops |
| `DashboardController` | ~30 | Dashboard index |
| `ServiceController` | ~100 | Insurance provider CRUD |
| `FeatureController` | ~100 | Insurance feature CRUD |
| `SettingController` | ~50 | App settings |

### Livewire Components

| Component | Purpose |
|-----------|---------|
| `LiveClientsTable` | Real-time active clients list |
| `LiveDashboardStats` | Real-time dashboard statistics |
| `LiveNotifications` | Real-time admin notifications |

---

## Security

- **Authorization:** 6 gates defined in `AuthServiceProvider` (`access-dashboard`, `manage-users`, `manage-clients`, `manage-settings`, `clear-cache`, `view-only`)
- **Roles:** `super_admin`, `admin`, `viewer`, `user`
- **Rate Limiting:** Auth (5/min), API (60/min), sensitive endpoints (10/min)
- **Security Headers:** CSP, X-Frame-Options DENY, X-Content-Type-Options nosniff via `AdminSecurityHeaders` middleware
- **Session:** 8hr lifetime, HTTPS-only, SameSite strict
- **CSRF:** All forms + AJAX via meta tag
- **14 middleware** including `check.blocked`, `track.client`, `admin.security`

---

## Testing

```bash
php artisan test                    # Run all tests
php artisan test --filter=Motor     # Run Motor domain tests only
php artisan test --parallel         # Run tests in parallel
```

### Test Organization

```
tests/
├── Feature/
│   ├── Domains/Motor/        ← 12 step action tests
│   ├── Domains/Payment/      ← Payment flow integration tests
│   ├── AdminCrudTest.php     ← Admin CRUD operations
│   ├── QuoteWizardTest.php   ← Full wizard flow tests
│   ├── PaymentFlowTest.php   ← Payment integration tests
│   └── ...
├── Unit/
│   ├── Domains/Motor/        ← Event unit tests
│   ├── Domains/Payment/      ← DTO unit tests
│   └── PaymentFlowServiceTest.php
```

---

## Database

### Seeding (order matters)

```bash
php artisan db:seed
```

Seeders run in this order:

1. `UserSeeder` — Admin users
2. `MobileCompanySeeder` — Network operators
3. `AddonSeeder` — Insurance add-ons (8)
4. `ServiceSeeder` — Insurance providers (15)
5. `FeatureSeeder` — Insurance features (12, type-specific)
6. `SettingsSeeder` — App settings

### Key Migrations

- Performance indexes: `2026_02_09_200000_add_performance_indexes.php`
- Feature details: `2026_02_15_000001_add_details_to_features_table.php`
- Admin control: `2026_02_10_*` series

---

## Configuration

| File | Purpose |
|------|---------|
| `config/admin.php` | Legacy admin prefix, IP allowlist (`ADMIN_ALLOW_IPS`) |
| `config/session.php` | Session lifetime, secure cookie, SameSite |
| `config/reverb.php` | WebSocket (Reverb) config |
| `config/services.php` | External API keys/endpoints |

---

## External Integrations

| Service | Adapter | Status |
|---------|---------|--------|
| Hyperpay | `HyperpayAdapter` | Implemented |
| Nafeth (identity) | `NafethAdapter` | Implemented |
| Tabby (BNPL) | — | Planned |
| Violations API | — | Planned (TODO in ViolationService) |

---

## Development Guidelines

See [`.github/copilot-instructions.md`](.github/copilot-instructions.md) for full coding standards including:

- Thin controllers (max 150 lines)
- Service layer patterns with DI
- Livewire 3 patterns
- RTL/localization (Arabic-primary)
- Security best practices
- Database query optimization

---

**Last updated:** February 14, 2026
