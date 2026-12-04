# Architecture Consolidation & Decision Register

**Record date:** 2026-12-04<br>
**Document status:** Static architecture reference<br>
**Accepted reference inputs:** Catalog & Pricing Analysis; Source of Truth & Component Ownership; Admin Catalog Governance & Consistency. These were accepted as bounded reference analyses, not as implementation approvals.

## Governance and execution status

| Item | Status |
|---|---|
| Administrative Governance Appendix | ACCEPTED — REFERENCE ONLY |
| Filament Ownership ADR | PROPOSED — PENDING APPROVAL |
| All ADRs in this register | PROPOSED — PENDING APPROVAL |
| INC-6B2-001 | OPEN |
| Phase 6B2 | FROZEN |
| Phase 7B | BLOCKED |
| Phase 8 | NOT AUTHORIZED |
| Production deployment | NOT APPROVED |

This document records current static evidence and proposed decisions. It does not authorize code changes, data changes, tests, builds, migrations, deployment, or resumption of a frozen phase. No operational or database integrity conclusion is implied.

## 1. Current Architecture

The inspected source presents one Laravel application and one application bootstrap, organized as a hybrid modular monolith. It contains distinct insurance-package and Motor catalog flows, plus multiple administration interfaces. Their conceptual overlap does not establish that one is a replacement for another.

| Area | Current evidence-based description |
|---|---|
| Application | Laravel 10 application; `artisan` and `public/index.php` load the same bootstrap. Route registration includes the web and API route files. |
| Insurance package catalog | `Insurance` stores package type, price, status, and image; `InsuranceBenefit` is related to it. `InsuranceRequest` stores request-level price breakdown and selected-benefit snapshots. |
| Motor catalog | `Service`, `Feature`, and `Addon` participate in the `Client`/Motor flow. This is a separate model and workflow from `Insurance`/`InsuranceBenefit`. |
| Administration | Filament and Super Admin both manage `Insurance`; Super Admin owns the currently evidenced benefit CRUD; Dashboard owns Service/Feature CRUD. Addon and standalone company administration remain unresolved. |
| Pricing | The package offer flow uses `InsurancePricingService`; the Motor flow calculates from `Service` and selected Addons in `SubmitStepFour`. These are separate code paths. |
| Quotes | The Eloquent model `App\Domains\Motor\Models\Quote`, a quotes-table migration, and `QuoteResultDTO` exist. `QuoteResultDTO::fromQuote()` accepts and reads a `Quote` instance. However, the bounded search did not establish an application caller of that adapter or an application workflow that constructs, queries, or persists the model as an active quote lifecycle. Model/type/adapter existence is proven; operational use is not. Preserve the artifacts pending a scoped consumer and ownership decision. |
| Routing | Source defines both Filament’s `/admin` panel path and a traditional Dashboard `/admin` route. Preserved historical route snapshots from an isolated copy resolve the root URI to the traditional Dashboard; see §4. |

### Proposed Catalog Architecture

Keep two bounded catalog contexts until business ownership is explicitly approved:

1. **Insurance packages:** `Insurance` and `InsuranceBenefit`, with request-level snapshots in `InsuranceRequest`. Filament is a proposed future reference interface for package fields and logos, not yet a complete catalog administrator because its benefit relation manager is not enabled.
2. **Motor catalog:** `Service`, `Feature`, and `Addon` remain distinct and continue to serve the `Client`/Motor flow. Dashboard is the currently evidenced CRUD owner for Service and Feature; Addon administration is unresolved.
3. **Companies and assets:** Do not infer a standalone company entity from the package image field. Resolve business ownership, canonical company identity, asset rights, and logo lifecycle before designing a company catalog.
4. **Pricing and quotes:** Keep current pricing flows separate until the authorized business owner approves pricing rules, tax/discount ownership, quote expiry, and historical snapshot semantics.

This is a proposal only. No consolidation, migration, deletion, or replacement is authorized by this document.

## 2. Architectural Decision Register

All entries remain **PROPOSED — PENDING APPROVAL**. Evidence references are indexed in §5.

| ADR | Decision topic | Proposed decision | Evidence / unresolved condition |
|---|---|---|---|
| ADR-001 | Application architecture | Preserve the current single Laravel application and its modular-monolith organization. Do not split or merge application boundaries based solely on directory or naming overlap. | Laravel requirement and shared bootstrap are visible in [`composer.json`](../composer.json#L20), [`artisan`](../artisan#L20), and [`public/index.php`](../public/index.php#L32). Historical deployment topology is not established by these files. |
| ADR-002 | Insurance catalog ownership | Keep `Insurance` and `InsuranceBenefit` as the current insurance-package data domain. Treat Filament/Super Admin dual editing as an ownership overlap; do not declare either UI the exclusive owner until permissions and benefit coverage are approved. | [`Insurance.php`](../app/Models/Insurance.php#L27), [`Insurance.php`](../app/Models/Insurance.php#L38), [`InsuranceBenefit.php`](../app/Models/InsuranceBenefit.php#L34), and the admin routes in [`web.php`](../routes/web.php#L174). |
| ADR-003 | Motor catalog ownership | Preserve `Service`, `Feature`, and `Addon` as a separate Motor catalog context. Dashboard currently owns Service/Feature CRUD; Addon administration remains unassigned. Do not merge these models into Insurance records. | [`Service.php`](../app/Models/Service.php#L11), [`Feature.php`](../app/Models/Feature.php#L30), [`Addon.php`](../app/Models/Addon.php#L29), [`SubmitStepThree.php`](../app/Domains/Motor/Actions/SubmitStepThree.php#L26). |
| ADR-004 | Admin interface ownership | Keep the three interfaces’ evidenced responsibilities distinct. Filament is a proposed future reference for insurance packages/logos only; Super Admin retains current benefit CRUD; Dashboard retains current Service/Feature CRUD. | [`InsuranceResource.php`](../app/Filament/Resources/InsuranceResource.php#L41), [`web.php`](../routes/web.php#L174), [`web.php`](../routes/web.php#L258), [`web.php`](../routes/web.php#L267). |
| ADR-005 | Authorization and resource policies | Separate authentication, panel admission, route authorization, and per-resource/per-operation authorization in the target design. Require explicit least-privilege decisions for each read/write/delete action before any interface becomes canonical. | [`User.php`](../app/Models/User.php#L66), [`Admin.php`](../app/Models/Admin.php#L88), [`EnsureSuperAdminAccess.php`](../app/Http/Middleware/EnsureSuperAdminAccess.php#L17), [`AuthServiceProvider.php`](../app/Providers/AuthServiceProvider.php#L15). No resource-policy mapping was found in the reviewed provider. |
| ADR-006 | Route ownership | Assign one intended handler to `/admin` before changing route definitions. Historical isolated-copy evidence shows the root URI registered to the traditional Dashboard and Filament resources registered below `/admin/...`; do not infer an HTTP response or production result from route registration alone. | Source: [`AdminPanelProvider.php`](../app/Providers/Filament/AdminPanelProvider.php#L29), [`web.php`](../routes/web.php#L253). Historical snapshots are listed in §4. |
| ADR-007 | Shared validation rules | Define shared validation contracts only for operations proven to mutate the same domain data, after business semantics are approved. Preserve distinct validation where the domain or operation differs. | Filament fields: [`InsuranceResource.php`](../app/Filament/Resources/InsuranceResource.php#L41); legacy request rules: [`StoreInsuranceFormRequest.php`](../app/Http/Requests/Backend/Insurances/StoreInsuranceFormRequest.php#L36); Motor rules: [`StoreServiceRequest.php`](../app/Http/Requests/StoreServiceRequest.php#L22). |
| ADR-008 | Logo and asset management | Retain the shared insurance-logo storage/resolution path as the current insurance-logo mechanism. Do not apply it automatically to Motor service images or treat existing assets as rights-cleared. | [`InsuranceLogoService.php`](../app/Services/InsuranceLogoService.php#L22), [`InsuranceLogoResolver.php`](../app/Services/InsuranceLogoResolver.php#L15), [`InsuranceResource.php`](../app/Filament/Resources/InsuranceResource.php#L88), [`InsuranceBackendController.php`](../app/Http/Controllers/Backend/Admin/InsuranceBackendController.php#L95). |
| ADR-009 | Pricing policy ownership | Keep package and Motor calculations separate until a commercial owner approves the authoritative base price, discounts, tax rate/version, rounding, and validity rules. Repeated 15% literals are evidence of duplicated implementation, not proof of approved commercial policy. | [`InsurancePricingService.php`](../app/Services/InsurancePricingService.php#L14), [`InsurancePricingService.php`](../app/Services/InsurancePricingService.php#L19), [`SubmitStepFour.php`](../app/Domains/Motor/Actions/SubmitStepFour.php#L23), [`SubmitStepFour.php`](../app/Domains/Motor/Actions/SubmitStepFour.php#L29). |
| ADR-010 | Quote lifecycle and historical pricing | The `Quote` model exists, but an active end-to-end consumer/lifecycle and owner remain unestablished. Do not activate, remove, or merge these artifacts based on their presence or search absence alone. For any approved quote lifecycle, define immutable price/tax/benefit snapshots and expiry/status transitions explicitly. | [`Quote.php`](../app/Domains/Motor/Models/Quote.php#L10), [`QuoteResultDTO.php`](../app/Domains/Motor/DTO/QuoteResultDTO.php#L34), [`EventServiceProvider.php`](../app/Providers/EventServiceProvider.php#L21), [`QuoteCreated.php`](../app/Domains/Motor/Events/QuoteCreated.php#L16), [`create_quotes_table.php`](../database/migrations/2026_02_10_143056_create_quotes_table.php#L22), [`InsuranceRequest.php`](../app/Models/InsuranceRequest.php#L202). |

## 3. Architectural Findings Register

Priorities describe review urgency, not authorization to implement. Findings GOV-01–GOV-10 consolidate the accepted Administrative Catalog Governance appendix; later IDs capture distinct, previously accepted catalog/pricing observations.

| ID | Priority | Finding | Affected components | Evidence status |
|---|---:|---|---|---|
| GOV-01 | P2 | Filament, Super Admin, and Dashboard have different current administrative responsibilities. | Three admin interfaces | Proven statically; accepted reference. |
| GOV-02 | P2 | Filament and Super Admin both edit `Insurance`, creating dual UI ownership of the same model. | `InsuranceResource`, `InsuranceBackendController` | Proven statically; exclusive UI ownership is not approved. |
| GOV-03 | P2 | Super Admin is the current evidenced owner of `InsuranceBenefit` CRUD; Filament’s relation manager is not enabled. | Benefits, both insurance UIs | Proven statically. |
| GOV-04 | P2 | Dashboard owns current Service/Feature CRUD and Service–Feature selection. | Dashboard, `Service`, `Feature` | Proven statically. |
| GOV-05 | P2 | Administrative ownership for Addon and standalone company records is unresolved. | `Addon`, company/logo domain | Bounded search found no corresponding admin owner; absence beyond that scope is not proven. |
| GOV-06 | P1 | Validation, authorization layering, price bounds, and file handling differ across the interfaces. | FormRequests, Filament fields, Dashboard requests | Proven differences; runtime authorization behavior is not established. |
| GOV-07 | P1 | `/admin` is defined by both the Filament panel path and traditional Dashboard route. Historical isolated-copy route snapshots register `/admin` to `DashboardController@index`, while Filament resource routes remain below that prefix. | `AdminPanelProvider`, `routes/web.php` | Static and historical route-registration evidence; no HTTP response/production conclusion. |
| GOV-08 | P1 | Benefit deletion is declared as GET. | Super Admin benefit route | Proven statically; recorded as a method-safety/design concern, not a tested exploit. |
| GOV-09 | P1 | Panel admission is not equivalent to permission for each resource operation. No explicit model policy mapping was found in the reviewed provider. | Guards, Filament resources, route middleware | Proven separation of checks; effective CRUD authorization needs an authorized runtime/role review. |
| GOV-10 | P2 | Filament as the future package/logo reference remains proposed; it does not currently cover all administrative functions. | Filament, Super Admin, Dashboard | Proposed decision only; no migration is authorized. |
| ARCH-11 | P2 | `Insurance`/`InsuranceBenefit` and `Service`/`Feature`/`Addon` are separate data/workflow systems; conceptual similarity does not prove duplication or replacement. | Insurance and Motor domains | Accepted static analysis; preserve boundaries pending business decision. |
| ARCH-12 | P1 | Package and Motor price calculations are separate; both currently contain a 15% VAT calculation. The commercial correctness and authority of that rate are unverified. | `InsurancePricingService`, `SubmitStepFour` | Proven code literals; commercial policy unverified. |
| ARCH-13 | P2 | The `Quote` Eloquent model exists and `QuoteResultDTO::fromQuote()` accepts and reads it, but no caller of that adapter or application workflow constructing/querying/persisting the model was established in the bounded search. `QuoteCreated` event/listener names do not prove model creation; the event carries a `Client`, and automatic event discovery is disabled with no explicit registration found for that listener. | `Quote`, migration, DTO, events/listeners, quote-related flows | Model and adapter method existence are VERIFIED STATIC; active persistence/lifecycle use is UNPROVEN. Retain pending a scoped call-site/ownership decision; absence in the bounded search is not proof of safe deletion. |
| ARCH-14 | P2 | `InsuranceRequest` includes price-breakdown fields and selected-benefit snapshots. The accepted analysis noted that snapshot consistency does not establish continued agreement with current catalog pricing. | `InsuranceRequest`, pricing flow | Snapshot fields proven; business/legal requirements for historical pricing unresolved. |
| ARCH-15 | P2 | A standalone company identity/source-of-truth was not established; insurance images are attached to package records in the reviewed UI. | Insurance company and logo ownership | Bounded static finding; domain ownership unresolved. |
| ARCH-16 | P0 gate | Static architecture evidence does not establish database integrity, incident closure, production authorization, or deployment readiness. | Incident and all later phases | Explicit project governance state; no technical inference overrides it. |

## 4. `/admin` Evidence Resolution

### Current source definition

- Filament panel path: [`AdminPanelProvider.php:29`](../app/Providers/Filament/AdminPanelProvider.php#L29).
- Traditional Dashboard route: [`routes/web.php:253`](../routes/web.php#L253).
- Therefore, source-level path overlap is confirmed.

### Preserved historical runtime route registration

The prior Phase 6 route baseline was generated in an isolated temporary copy, not by this documentation task and not against production. The preserved checkpoint records:

- Commit baseline: `main`, `d36df537b89bc07a915e3312352c383a361ef6f7`.
- `route:list --json`: 271 routes without route cache and 271 with a fresh route cache; method/URI sets matched.
- `/admin` registered to `App\Http\Controllers\Dashboard\DashboardController@index`, route name `dashboard`.
- Filament routes were registered below the same prefix, including `/admin/login`, `/admin/insurances`, and `/admin/insurance-requests`.
- The expected standalone Filament dashboard route was not present in that snapshot.

Preserved artifacts:

- `C:\Users\ali\.copilot\session-state\86f03bdc-5f31-4cb8-85ab-0b90138bf822\files\phase6\routes-no-cache.json`
- `C:\Users\ali\.copilot\session-state\86f03bdc-5f31-4cb8-85ab-0b90138bf822\files\phase6\routes-fresh-cache.json`
- Duplicate preserved copies exist under `files\inc-6b2-001\evidence-20261204T050500\phase6\`.
- Checkpoint: `checkpoints\007-272b2e8a.md`, sections “Runtime Route Baseline” and “نتيجة المسارات”.

**Interpretation:** Historical route-registration evidence resolves the earlier uncertainty about the registered root handler in that isolated snapshot: it was the traditional Dashboard. It does **not** prove that an HTTP request returned a particular status, that the live/original application had identical runtime behavior, or that production behaved the same. No prior preserved route snapshot examined here proves an actual `/admin` 404. This task did not run `route:list` or issue an HTTP request.

## 5. Component Retention Matrix

| Component | Current evidenced owner/use | Consolidation disposition |
|---|---|---|
| `Insurance` | Insurance package model; edited in Filament and Super Admin | Retain. Do not remove either UI before a separately approved replacement and authorization proof. |
| `InsuranceBenefit` | Benefit model; CRUD in Super Admin | Retain. Filament relationship management is a gap, not evidence that the data is obsolete. |
| `Service` / `Feature` | Motor catalog and Dashboard CRUD | Retain as a separate domain. Do not map to `Insurance`/`InsuranceBenefit` solely by naming similarity. |
| `Addon` | Motor flow relation and pricing input; admin owner unresolved | Retain; do not create or remove an admin surface without business ownership approval. |
| Company records | No independent owner/model established in accepted scope | Preserve current assets and package image behavior; resolve commercial identity/rights before introducing a company catalog. |
| `InsurancePricingService` | Used by the package offer flow | Retain; do not merge its rules with Motor pricing before policy approval. |
| `SubmitStepFour` pricing | Used by the Motor flow for Service plus Addons | Retain separately until a signed shared-pricing decision exists. |
| `Quote` model, migration, and DTO | Model exists; DTO includes a `fromQuote(Quote)` adapter, but a caller of the adapter and application persistence lifecycle remain unestablished in the bounded search | Preserve pending a complete consumer/owner decision; no activation or deletion based on artifact presence or search absence. |
| `InsuranceLogoService` / `InsuranceLogoResolver` | Shared insurance-logo storage/resolution | Retain; verify rights and asset provenance independently. Do not assume Motor service images use the same domain policy. |
| Filament, Super Admin, Dashboard routes/views | Different current capabilities | Retain until every affected operation has an approved replacement and least-privilege evidence. |

## 6. Evidence Index

### Current source evidence

| Topic | Primary source references |
|---|---|
| Single Laravel application/bootstrap | [`composer.json:20`](../composer.json#L20), [`artisan:20`](../artisan#L20), [`public/index.php:32`](../public/index.php#L32), [`RouteServiceProvider.php:32`](../app/Providers/RouteServiceProvider.php#L32) |
| Insurance package and benefits | [`Insurance.php:27`](../app/Models/Insurance.php#L27), [`Insurance.php:38`](../app/Models/Insurance.php#L38), [`InsuranceBenefit.php:23`](../app/Models/InsuranceBenefit.php#L23), [`InsuranceBenefit.php:34`](../app/Models/InsuranceBenefit.php#L34) |
| Motor catalog and use | [`Service.php:11`](../app/Models/Service.php#L11), [`Feature.php:30`](../app/Models/Feature.php#L30), [`Addon.php:29`](../app/Models/Addon.php#L29), [`SubmitStepThree.php:26`](../app/Domains/Motor/Actions/SubmitStepThree.php#L26), [`SubmitStepFour.php:23`](../app/Domains/Motor/Actions/SubmitStepFour.php#L23) |
| Admin UI ownership | [`InsuranceResource.php:41`](../app/Filament/Resources/InsuranceResource.php#L41), [`InsuranceResource.php:227`](../app/Filament/Resources/InsuranceResource.php#L227), [`web.php:153`](../routes/web.php#L153), [`web.php:174`](../routes/web.php#L174), [`web.php:252`](../routes/web.php#L252), [`web.php:258`](../routes/web.php#L258), [`web.php:267`](../routes/web.php#L267) |
| Authorization separation | [`User.php:66`](../app/Models/User.php#L66), [`Admin.php:88`](../app/Models/Admin.php#L88), [`EnsureSuperAdminAccess.php:17`](../app/Http/Middleware/EnsureSuperAdminAccess.php#L17), [`AuthServiceProvider.php:15`](../app/Providers/AuthServiceProvider.php#L15), [`ServiceController.php:15`](../app/Http/Controllers/Dashboard/ServiceController.php#L15) |
| Validation differences | [`InsuranceResource.php:51`](../app/Filament/Resources/InsuranceResource.php#L51), [`StoreInsuranceFormRequest.php:36`](../app/Http/Requests/Backend/Insurances/StoreInsuranceFormRequest.php#L36), [`UpdateInsuranceFormRequest.php:39`](../app/Http/Requests/Backend/Insurances/UpdateInsuranceFormRequest.php#L39), [`StoreServiceRequest.php:22`](../app/Http/Requests/StoreServiceRequest.php#L22), [`FeatureRequest.php:22`](../app/Http/Requests/FeatureRequest.php#L22) |
| Logo storage/resolution | [`InsuranceLogoService.php:22`](../app/Services/InsuranceLogoService.php#L22), [`InsuranceLogoService.php:47`](../app/Services/InsuranceLogoService.php#L47), [`InsuranceLogoResolver.php:15`](../app/Services/InsuranceLogoResolver.php#L15), [`InsuranceResource.php:88`](../app/Filament/Resources/InsuranceResource.php#L88) |
| Separate pricing paths | [`InsurancePricingService.php:14`](../app/Services/InsurancePricingService.php#L14), [`InsurancePricingService.php:19`](../app/Services/InsurancePricingService.php#L19), [`SubmitStepFour.php:23`](../app/Domains/Motor/Actions/SubmitStepFour.php#L23), [`SubmitStepFour.php:29`](../app/Domains/Motor/Actions/SubmitStepFour.php#L29) |
| Quote model existence versus operational use | [`Quote.php:10`](../app/Domains/Motor/Models/Quote.php#L10), [`QuoteResultDTO.php:34`](../app/Domains/Motor/DTO/QuoteResultDTO.php#L34), [`EventServiceProvider.php:21`](../app/Providers/EventServiceProvider.php#L21), [`EventServiceProvider.php:50`](../app/Providers/EventServiceProvider.php#L50), [`QuoteCreated.php:16`](../app/Domains/Motor/Events/QuoteCreated.php#L16), [`LogQuoteCreation.php:14`](../app/Domains/Motor/Listeners/LogQuoteCreation.php#L14), [`create_quotes_table.php:22`](../database/migrations/2026_02_10_143056_create_quotes_table.php#L22) |
| Historical price/benefit snapshots | [`InsuranceRequest.php:202`](../app/Models/InsuranceRequest.php#L202), [`InsuranceRequest.php:294`](../app/Models/InsuranceRequest.php#L294), [`create_quotes_table.php:22`](../database/migrations/2026_02_10_143056_create_quotes_table.php#L22) |
| Source-level `/admin` | [`AdminPanelProvider.php:29`](../app/Providers/Filament/AdminPanelProvider.php#L29), [`web.php:253`](../routes/web.php#L253) |
| Benefit delete method | [`web.php:185`](../routes/web.php#L185), [`InsuranceBackendController.php:523`](../app/Http/Controllers/Backend/Admin/InsuranceBackendController.php#L523) |

### Accepted reports and historical references

- **Catalog & Pricing Analysis** — accepted as a bounded static reference; component inventory and relationship analysis are not repeated here.
- **Source of Truth & Component Ownership** — accepted as a bounded static reference; its ownership decisions remain subject to the stated limits.
- **Admin Catalog Governance & Consistency** — accepted as an administrative reference appendix; the ten governance findings are consolidated above.
- These accepted reports were delivered in prior conversation turns and were not saved as separate repository files; their accepted titles are the available references.
- **Historical route baseline** — Phase 6 isolated-copy route snapshots and checkpoint `007-272b2e8a.md`; these are runtime route-registration evidence for that isolated snapshot, not evidence of production behavior.
- **Commit reference:** the preserved Phase 6 baseline identifies `main` at `d36df537b89bc07a915e3312352c383a361ef6f7`. Current source line references in this document describe the inspected working tree; they should not be attributed to that commit unless separately shown to match it.

## 7. Prioritized Remediation Backlog — Not Authorized for Execution

| Priority | Prerequisite / decision | Future deliverable |
|---|---|---|
| P0 — external gate | Authorized DBA assessment and formal closure of `INC-6B2-001`; approval of the isolation redesign. | Only then reconsider frozen operational work. This register does not satisfy this gate. |
| P1 — governance | Approve explicit read/create/update/delete/restore permissions per interface and resource; verify least privilege independently from panel entry. | Authorization matrix and approved policies/route guards. |
| P1 — routing | Approve ownership of `/admin` and the desired Filament root/dashboard behavior. | Route ownership decision and post-authorization route tests; no current `route:list` or HTTP request was run for this document. |
| P1 — mutation semantics | Review state-changing GET routes, including benefit deletion. | Approved method/CSRF behavior and regression coverage. |
| P2 — domain ownership | Decide Addon and company/catalog ownership without collapsing distinct business concepts. | Signed domain ownership map. |
| P2 — data-input contracts | After ownership is approved, align validation for operations mutating the same records, including numeric precision/ranges, statuses, relationships, and uploaded files. | Shared validation specification and focused tests. |
| P2 — assets | Establish source, license/rights, attribution, and lifecycle requirements for every logo/image before adopting a common asset owner. | Asset provenance register and approved retention policy. |
| P2 — pricing/quotes | Obtain commercial approval for VAT, discount, rounding, price validity, quote lifecycle, and snapshot requirements. | Signed pricing-policy and quote-lifecycle decisions. |
| P3 — implementation planning | Only after ADR approval and incident/phase gates. | Small, reversible changes with a replacement map, rollback plan, and evidence preservation. |

## 8. Scope and Limitations

- This is a documentation-only consolidation; no project code or configuration was changed.
- No tests, builds, application commands, migrations, database connections, or deployments were performed.
- Historical `/admin` conclusions refer only to the preserved isolated-copy route snapshots described in §4.
- Static findings do not establish production authorization behavior, database integrity, commercial pricing correctness, asset rights, or production readiness.
- Preserve all existing code, data, and prior evidence unless a separately approved change explicitly supersedes them.
