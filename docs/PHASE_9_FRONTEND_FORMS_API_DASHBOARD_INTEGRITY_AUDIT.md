# Phase 9 — Frontend, Forms, API & Dashboard Integrity Audit

**Scope:** static source review of the current `tameni_last_fix` tree only.<br>
**Repository root:** `D:\insurance_project(2025)\tameni_last_fix`<br>
**Prepared:** 2026-12-04<br>
**Classification:** reference audit; not an operational or production acceptance.

## 0. Scope, evidence rules, and status

This review did not start the application, run `route:list`, build assets, execute tests, connect to any database, inspect live records, or contact external services. It did not modify application code, activate a broadcast channel, or expand any broadcast payload. Existing payment/authentication collection and broadcast paths were not tested or re-enabled. Relevant code was read only to identify current source-level exposure and scope boundaries.

Evidence labels:

- **VERIFIED STATIC** — directly visible in current source; says nothing by itself about whether production is running that code.
- **HISTORICALLY VERIFIED** — established by earlier preserved evidence; included only where relevant.
- **RUNTIME UNVERIFIED** — needs an approved isolated runtime check.
- **POTENTIAL ISSUE** — source pattern warrants review; impact or exploitability is not established here.
- **CONFIRMED ISSUE (STATIC)** — the stated behavior follows directly from source, but actual exposure/runtime remains unverified.
- **BLOCKED** — requires database, deployment, browser, or authorized operational evidence that was not accessed.

The project gates remain unchanged: `INC-6B2-001: OPEN`; Phase 6B2 `FROZEN`; Phase 7B `BLOCKED`; Phase 8 `NOT AUTHORIZED`; production `NOT APPROVED`. This Phase 9 audit does not close or override any gate.

## Executive summary

1. The source contains distinct frontend groups—the Vite-backed customer layout, the direct-asset Motor layout, the traditional admin dashboard, and the Filament panel theme/hook. These are not evidence of four independent Laravel applications.
2. The current package-selection flow is server-rendered from `Insurance`/`InsuranceBenefit`; the Motor quote flow is separately server-rendered from `Service`/`Feature`/`Addon`, with client-side filtering and display calculations. The server validates selections and computes persisted Motor totals.
3. **High-priority static data-protection finding:** `FormSubmitted` broadcasts a generic submitted `data` array and errors on a public channel. The public form endpoints dispatch it with submitted contact/quote form data, including the unvalidated request array on validation failure. No authenticated channel callback exists for a public `Channel`.
4. **High-priority static dashboard finding:** the Livewire client table selects and renders sensitive credential/payment fields in admin UI/component state. This is code evidence only; no actual records were read.
5. Approval status is exposed through a public GET route keyed by request ID, and the waiting page polls every 2.5 seconds. The source does not bind that status lookup to the requesting session; returned rejection details and redirects are also tied to that ID. Treat as a potential authorization/privacy issue pending approved review.
6. Several admin request lists/status payloads use unpaginated `get()`. The Livewire client list itself is paginated and capped, but polls every 10 seconds.
7. A separate public demo quote API fabricates an EGP quote using `rand()` and a simulated delay. It is not evidence of the project’s Saudi insurance pricing source. A test broadcast route also supplies synthetic request data; the same path is declared twice in `routes/web.php`.
8. Static UI/server validation differs in Motor Step Two. The Motor quote comparison also reports base-package totals while the offer card separately recalculates selected-addon totals; the comparison does not include those addon selections.
9. CSS includes active duplicate footer selectors from two different files and a later design-system stylesheet overlapping Vite’s `.bcare-btn` rules. Actual visual effects, breakpoints, contrast, keyboard behavior, and screen-reader output remain unverified without authorized browser testing.
10. Migration source includes several indexes relevant to dashboard filters, but deployed schema/index state and query plans remain blocked. No load or regression tests were run.

## 1. Frontend Architecture Report (9A)

### 1.1 Template and asset stacks

| Stack | Template/layout evidence | Asset entry strategy | Interpretation |
|---|---|---|---|
| Main customer pages | `resources/views/layouts/top.blade.php` and `bottom.blade.php`; e.g. `insuranceType.blade.php` extends `layouts.home` | Vite `resources/css/app.css` + `resources/js/app.js`; direct `public/css`, `public/style_files/frontend`, CDN assets and inline scripts/styles are also loaded | Hybrid current/legacy asset stack within one Laravel application |
| Motor customer quote pages | `resources/views/frontend/layout/head.blade.php`, `foot.blade.php`, and `frontend/steps/step-three.blade.php` | Direct assets under `public/frontend`, `public/style_files`, and page-level files such as `public/css/insurance-quotes.css`; not a separate Vite entry for the quote script | Separate view/asset family; does not establish an independent application |
| Traditional admin dashboard | `resources/views/admin/dashboard/layout/master.blade.php` and admin pages | Vite `resources/css/admin.css` + `resources/js/admin.js`; other admin pages also load Vite `app.js` in their bottom layout | Dashboard bundle distinct from customer bundle |
| Filament | Filament panel theme entry and provider hook | Vite theme `resources/css/filament/admin/theme.css`; injected `filament-realtime-scripts` view and a direct public JS file | Admin panel integrated into the same Laravel bootstrap; distinct panel assets |

`vite.config.js` declares five Vite inputs: app CSS/JS, admin CSS/JS, and the Filament theme. Its vendor chunks are output organization, not proof of separate applications. Directly loaded files such as `style_files/frontend/js/main.js` and `frontend/assets/js/step-three-quotes.js` are not themselves Vite inputs.

`resources/js/app.js` imports `bootstrap.js`, `echo.js`, BCare CSS, Bootstrap, Alpine, and UI libraries. `resources/js/admin.js` is the dashboard entry. `resources/js/app.backup.js` was identified in the prior static inventory as not declared as an entry; this audit did not establish its runtime use.

### 1.2 Customer page ownership and data origins

- Package offers: `HomePageFrontendController::insuranceType()` retrieves available `Insurance` records with `insuranceBenefits`; `insuranceType.blade.php` renders those server-provided values.
- Motor offers: `QuoteController::stepThreeView()` supplies services and addons to `frontend/steps/step-three.blade.php`; the feature relation is eager-loaded by `SubmitStepThree::getAvailableServices()`.
- The Motor page/controller naming “Quote” describes the journey, not proof that the separate Eloquent model `App\Domains\Motor\Models\Quote` is instantiated or persisted by that flow. The model and `QuoteResultDTO::fromQuote()` adapter exist, but the bounded review did not establish an application caller of the adapter or an application workflow that constructs, queries, or persists the model. See the architecture register and §11 evidence index.
- The package flow and Motor flow are different domain/data sources. Their coexistence is not evidence by itself that one is obsolete or that the app is multiple Laravel applications.
- The generic `/realtime-forms` page and `/api/forms/*` demo endpoints are not shown to be the source for either accepted package pricing or the Motor quote workflow.

## 2. CSS Conflict & Duplication Report (9B)

### 2.1 Verified style-stack overlap

**Confirmed duplicate selector source:** the main layout loads Vite `app.js`, which imports `resources/css/bcare-footer.css`, and also directly loads `public/style_files/frontend/css/bcare-footer.css`. Both define the `.bcare-ref-footer` selector family. Their SHA-256 values differ:

| File | SHA-256 |
|---|---|
| `D:\insurance_project(2025)\tameni_last_fix\resources\css\bcare-footer.css` | `5ACB6DC0704AB956B9272E7C87F33D733D469DAC3189C77D8AEF413CDED42EC2` |
| `D:\insurance_project(2025)\tameni_last_fix\public\style_files\frontend\css\bcare-footer.css` | `B489D4F218289697E6419E995701DED1F940A2F3939F9D67EE1BE417F08CAAB5` |

This proves duplicate active rule sources and non-identical files; it does not prove a visible defect. The page loading order makes later matching rules eligible to win the cascade.

**Potential cascade conflict:** `resources/css/bcare-core.css` and `public/css/bcare-design-system.css` both define `.bcare-btn` and related variants. The main layout loads the Vite bundle and then the design-system stylesheet. Rule/property differences can therefore affect the same elements depending on specificity/order. No visual result was measured.

`insuranceType.blade.php` also contains extensive page-level CSS, including responsive rules and later refinements of tab/card selectors. It coexists with the global layout styles. The `frontend.layout.*` stack instead loads Bootstrap and its own RTL/custom stylesheet family. This makes page-family-aware CSS review necessary; a repository-wide selector name match alone is not proof of an active conflict on every page.

### 2.2 RTL, responsive behavior, accessibility, overlays

- The direct frontend layout sets `lang="ar" dir="rtl"`; the Motor quote page also declares `dir="rtl"`.
- Responsive rules are present in package-page CSS, frontend assets, quote CSS, and the shared footer. Source breakpoints include 575/576, 600, 640, 768, 992, 1000, 1200, 1400 pixels. Presence does not prove layout correctness at those widths.
- Step Two has explicit label/error associations, `aria-describedby`, `aria-invalid`, focus transfer, and a keyboard-conscious numeric filter. The pending-approval page uses `role="status"`, `aria-live="polite"`, `aria-busy`, and disables spinner animation under `prefers-reduced-motion`.
- The quote page uses landmarks, labels, live result/total regions, table column headings, image alternatives, and native `details` elements.
- **Potential accessibility gap:** the package page’s tab buttons are ordinary buttons with `data-tab`; the observed markup does not declare tab roles, selected state, or tab-panel relationships. The JS toggles active classes. Keyboard/screen-reader behavior is not verified.
- Loading indicators exist in the package selection page, pending-approval page, and Livewire admin views. Modal/overlay stacking, focus trapping/restoration, contrast, zoom, and actual responsive rendering remain **RUNTIME UNVERIFIED**; no browser test was performed.

## 3. JavaScript Dependency Matrix (9A/9C)

| Module | Loaded by / purpose | Data responsibility | Evidence status |
|---|---|---|---|
| `resources/js/app.js` | Vite customer bundle; imports bootstrap, Echo, styling and UI libraries | Shared customer behavior and realtime setup | VERIFIED STATIC |
| `resources/js/admin.js` | Vite dashboard bundle; listens to dashboard events | Admin dashboard updates | VERIFIED STATIC |
| `resources/js/composables/useHttp.js` | Generic Fetch wrapper with JSON/error normalization and same-origin credentials default | Provides reusable HTTP handling; no evidence here that the insurance offer/approval pages use it | VERIFIED STATIC; page-specific usage unproven |
| `public/frontend/assets/js/step-two-form.js` | Direct asset for Motor Step Two | Browser-side field filtering, validation, focus/error presentation | VERIFIED STATIC |
| `public/frontend/assets/js/step-three-quotes.js` | Direct asset for Motor quote Step Three | Local sorting/filtering, selected-addon display totals, comparison rows, form submission | VERIFIED STATIC |
| Inline script in `pendingApproval.blade.php` | Customer waiting page | Public status polling by request ID | VERIFIED STATIC |
| `public/js/filament-realtime.js` | Injected by Filament hook on panel pages | Existing private-dashboard listener for payment-related refresh notifications | Existing code only; no channel/payload was added or tested |

## 4. Fetch & Axios Contract Report (9C)

### 4.1 Legitimate insurance flows

| Flow | Request/response contract visible in source | Validation and error behavior | Finding |
|---|---|---|---|
| Package list `GET /insuranceType` | Server renders `thirdPartyInsurances`, `fullInsurances`, each with benefits; view renders base price and logo | Query exception returns an explicit unavailable state; empty result has a separate no-offers state | Server-derived catalog; no client fetch required |
| Package choice `POST /insuranceTypeRequest` | Form posts `insurance_id` and optional benefit IDs; controller updates the request and session, then redirects to payment form | FormRequest checks availability and benefit membership; controller re-resolves available insurance, filters selected benefits through that insurance relation, then calculates price server-side | Contract is server-authoritative for package and base pricing |
| Motor Step Two | HTML form posts to `stepTwoAction`; `StepTwoRequest` validates server-side | UI validation differs on phone optionality, insurance-type enum, and zero vehicle value; see §5 | POTENTIAL ISSUE |
| Motor Step Three | Form posts selected `service_id` and addon IDs; `StepThreeRequest` checks session client binding and active addon IDs; `SubmitStepThree` re-resolves service/price column and active addons | Form submission is not an API Fetch/Axios call; server validates again | Client display is not trusted as the stored price |
| Motor Step Four total | Server reads service price and selected addon prices, sums them, applies 15% VAT, and stores the total | No browser result was checked against server output | Server-derived persisted calculation; runtime consistency unverified |
| Approval status `GET /check-approval-status/{id}` | Returns `pending`, `approved`, or `rejected`, plus a redirect/message on terminal states | Route is in the public customer route section; lookup is by ID with no source-level session ownership check | POTENTIAL ISSUE: status privacy/authorization and polling semantics |

The `useHttp.js` wrapper returns normalized success/error results and catches transport errors, but no evidence was found that it governs these server-rendered form flows. Do not treat the helper’s existence as proof that all requests use consistent error handling.

### 4.2 Demo/test endpoint contract, not accepted pricing

`routes/api.php` exposes `/api/forms/contact`, `/api/forms/quote`, and `/api/forms/notify` without an auth middleware in that route group. The quote handler identifies itself as simulated, sleeps, generates a random EGP amount, and broadcasts it. It is **not** a valid source of the Saudi package or Motor prices. The contact/quote handlers also broadcast the full request array on validation failure via `FormSubmitted`.

**CONFIRMED ISSUE (STATIC):** the demo endpoint’s quote amount is synthetic and the broadcast data contract includes user-supplied fields. Whether the endpoints are deployed/reachable is RUNTIME UNVERIFIED.

## 5. Customer Forms & Steps Matrix (9D)

| Step | View/source | Server owner / rule | Client behavior | Assessment |
|---|---|---|---|---|
| Package discovery | `insuranceType.blade.php` | `HomePageFrontendController::insuranceType()` loads available packages and benefits | Tabs/cards are switched locally; package data rendered by Blade | Server-derived catalog; visual/tab accessibility unverified |
| Motor vehicle/customer inputs | `frontend/steps/step-two.blade.php`, `StepTwoRequest.php` | Server requires the selected vehicle/insurance fields; phone is nullable but format-constrained if present; estimated value is numeric with minimum zero | Client currently requires a phone, allows only a strict 1/2 insurance type, and requires positive integer-like vehicle value | **POTENTIAL ISSUE:** browser can reject inputs server accepts; server can accept values UI rejects |
| Motor offer list | `frontend/steps/step-three.blade.php` | Controller/action loads services by insurance type and active addons; features are eager-loaded | Browser sorts and budget-filters by server-rendered prices; addon choices are calculated locally for the displayed total | Display logic only; server revalidates service/addons |
| Offer comparison | `step-three-quotes.js` and quote view | Comparison uses rendered base price, VAT and base total | Selected addon totals are updated in each card, but comparison rows use `data-price`/`data-total` and do not add selected addons | **POTENTIAL ISSUE:** selected extras may not be reflected in comparison totals |
| Price confirmation | `SubmitStepFour.php` | Re-reads service and selected addon prices, computes subtotal, VAT and total, stores total | No client-side persisted price is authoritative | Server calculation is present; commercial policy correctness not independently verified |
| Package summary | `insuranceInformation.blade.php` | Uses controller-provided pricing snapshot | Displays base, discount, subtotal, VAT and total; star rating is static markup | Price is server-derived; company rating is not established |
| Approval wait | `pendingApproval.blade.php` | `checkApprovalStatus()` looks up `InsuranceRequest` by ID | Polls every 2.5 seconds; an HTTP error returns silently; `setInterval` can invoke another request before a slow one completes | **POTENTIAL ISSUE:** silent HTTP failures and overlapping polling; status endpoint ownership also needs review |

The Step Two discrepancies are source comparisons, not evidence that a specific customer submission failed. The package flow’s server validation does enforce benefit/package relation, and the Motor flow re-resolves service and addon data before persistence.

## 6. Dashboard Data Source Matrix (9E)

| Dashboard/component | Source of truth in code | Filters/paging | Integrity notes |
|---|---|---|---|
| Live dashboard statistics | `DashboardStatsService`: `Client` counts for active/total/today/pending/blocked; `ClientSession` count for visits; 10-second cache on core counts | Scalar counts; no raw list | The metric named “pending approval” counts `Client.card_approval_status`, not `InsuranceRequest.request_status` |
| Live client table | `ClientQueryService::getFilteredClients()` over `Client`; eager-loads `mobile_company`; search/status/step/card/date filters | Paginated; Livewire defaults to 15 and permits 15/25/50/100; 10-second query cache; view polls every 10 seconds | Page source is the legacy Client workflow, not an InsuranceRequest list |
| Super Admin request dashboard | `AdminDashboardController::index()` reads `InsuranceRequest`, cards/latestCard, and payment summary relations | `get()` without pagination | **POTENTIAL ISSUE:** unbounded request/card result and payload growth |
| Super Admin statuses endpoint | `AdminDashboardController::statuses()` returns all request IDs and integer `status` values | `get()` without pagination | **POTENTIAL ISSUE:** payload grows with total requests; this field is not the same as the separate `request_status`/`approval_status` fields |
| Super Admin request index | `InsuranceRequestsBackendController::index()` loads each request with cards | `get()` without pagination | **POTENTIAL ISSUE:** unbounded list with all card relations |
| Request summary endpoint | `InsuranceRequestsBackendController::summary()` returns count and latest request metadata | Aggregate plus one latest row | Small response shape in source; runtime response not sampled |
| Visitor statistics | `AdminDashboardController::visitorsSummary()` and the visitor tracking tables | Counts by today/active/total | Actual contents, retention, test-data contamination, and accuracy are BLOCKED without authorized DB evidence |

**State consistency:** several distinct status concepts coexist: `Client.card_approval_status`, `InsuranceRequest.status`, `request_status`, and `approval_status`. Source shows separate dashboard components consuming different fields. This is a **verified static ownership mismatch**, not proof that displayed values are wrong for their intended workflow. No single canonical status policy can be inferred from these views alone.

### 6.1 Dashboard authorization and sensitive fields

- Super Admin controller routes are grouped under `auth:super_admin` and `EnsureSuperAdminAccess`; the ordinary dashboard route group separately uses `auth`, `can:access-dashboard`, and `admin.security`. Filament uses its configured `Authenticate` middleware. These establish distinct entry gates, not proof that every individual operation has least-privilege policy enforcement.
- Livewire mutation methods visibly check `Gate::denies('manage-clients')` before client block/delete operations. The detail/list reads depend on the protected panel/component mounting context; runtime authorization was not tested.
- **CONFIRMED ISSUE (STATIC; HIGH PRIORITY):** `ClientQueryService::TABLE_COLUMNS` selects authentication-related password fields into the Livewire table query; the table template renders them. `LiveClientsTable::showClientDetail()` copies the full Client model to Livewire state and adds payment-card fields; the drawer template renders those values. This report does not inspect or reproduce any actual value. This finding is a source-level data-minimization exposure, not a claim about production access or actual records.
- `InsuranceRequestsBackendController::show()` also serializes the request and its cards for AJAX callers. Actual field exposure depends on the model serialization/casts and caller authorization; this was not runtime-tested.
- **BLOCKED:** the repository cannot establish whether the records currently present are real, synthetic, stale, or empty.

## 7. Realtime Security & Consistency Report (9F)

No new channel was created, no existing channel was enabled, and no event payload was expanded.

| Channel/event | Current source behavior | Assessment |
|---|---|---|
| `dashboard` | Private channel; authorization callback requires `access-dashboard` or an authorized Super Admin. Existing `ClientUpdated`, `CardSubmitted`, `OtpSubmitted`, and request-created event listeners exist. | **VERIFIED STATIC** authorization callback; subscription and runtime authorization untested |
| `admin.live` | Private channel; callback permits authorized Super Admins or users with dashboard access | **VERIFIED STATIC** callback |
| `client.{sid}` | Broadcast authorization compares the supplied SID to a cookie | **POTENTIAL ISSUE / RUNTIME UNVERIFIED:** guest/auth behavior and SID binding were not exercised |
| `realtime-forms` | `FormSubmitted` uses a public `Channel`; `broadcastWith()` includes `data` and `errors`. Public contact/quote routes dispatch request data on validation failures and validated data on success. | **CONFIRMED ISSUE (STATIC; HIGH PRIORITY):** user-submitted form data is broadcast on a channel without a channel authorization callback |
| `insurance-requests` | `NewInsuranceRequestEvent` uses a public `Channel` and includes request identifying fields. The only dispatch found is the `/test-broadcast` route’s synthetic object; it is not shown as the active legitimate request-creation path. | **CONFIRMED STATIC test/demo path;** do not treat as proof that real requests are broadcast. The duplicate route declaration makes effective runtime route behavior unverified |
| Filament payment listener | Existing injected script subscribes to the private dashboard channel and handles a payment-related refresh event. | Existing path only; no payload expansion, reactivation, or end-to-end testing was performed |

The public form channel is a privacy concern even though it is labelled “realtime forms”: current code forwards dynamic submitted data, and the listener/consumer inventory does not establish who may subscribe. This audit does not prescribe or implement a new channel. Any future remediation should minimize the event to non-sensitive operational metadata and require an independently reviewed authorization design; do not broadcast form contents.

## 8. Scalability Risk Report (9G)

| Area | Static evidence | Risk classification |
|---|---|---|
| Super Admin request lists | Two request controllers use unbounded `get()`; one eager-loads cards and latestCard/payment relations | POTENTIAL ISSUE: memory, response size, and rendering cost scale with total records |
| Status polling payload | `statuses()` returns all request IDs/status values; the dashboard refreshes periodically | POTENTIAL ISSUE: unbounded payload plus repeated transfer |
| Livewire polling | Stats and client views each use `wire:poll.10s`; status page polls at 2.5s; old dashboard refreshes at 15s | POTENTIAL ISSUE: cumulative request/query load; status polling has no visible in-flight guard |
| Client list | Paginated 15–100 rows, selected columns and relation eager-load, 10-second cache | Positive static controls; no observed result size or DB timing |
| Client CSV export | `ClientQueryService::exportFilteredClients()` returns all filtered rows with `get()` before the Livewire component streams them | POTENTIAL ISSUE: memory use grows with export size even though the interactive table is paginated |
| Motor offer list | Service list is cached for 300 seconds and eager-loads filtered features; active addons are loaded as a collection | POTENTIAL ISSUE only if catalog size grows materially; no measured payload |
| Dashboard count queries | Several cached scalar counts; `getLiveStats()` aggregates multiple calls | Query count is visible; actual cache hit rates and DB cost are BLOCKED |
| Search | Name query uses substring matching; national number/phone use prefix matching; indexes are present for some client columns | Potentially non-sargable name search; actual query plan is BLOCKED |
| Index coverage | Migrations add indexes for client activity/status/date/phone/national-number fields, insurance-request identity/category/created/status-related fields, and card/session tracking | Static coverage only. Migration execution state, redundant physical indexes, selectivity, FK constraints, and query plans are BLOCKED |
| N+1 | Key package and Motor offer reads eager-load benefits/features; dashboard request queries eager-load cards/payment relations | Source reduces obvious N+1 patterns for those views; eager-loading all rows can still amplify unbounded payloads |
| Memory and stability | No process metrics, production data volume, concurrency profile, or load-test output was accessed | BLOCKED |

No performance claim or readiness score is made without a synthetic-data isolated load test and query-plan evidence.

## 9. Static Findings & Remediation Backlog

Priorities are review order, not authorization to change production or sensitive flows.

| ID | Priority | Status | Finding | Evidence | Safe next review |
|---|---|---|---|---|---|
| P9-01 | P1 | CONFIRMED ISSUE (STATIC) | Generic form payload/error data is broadcast on public `realtime-forms`; public handlers dispatch user-submitted content | `FormSubmitted.php:43-70`; `RealtimeFormController.php:23-68, 80-120`; `routes/api.php:68-80` | Security/data-protection owner to review; do not send form contents over realtime |
| P9-02 | P1 | CONFIRMED ISSUE (STATIC) | Livewire admin table query/template includes authentication/payment secret fields in component state and rendered UI | `ClientQueryService.php:20-40, 80-100`; `LiveClientsTable.php:183-223`; `live-clients-table.blade.php:185-210, 365-455` | Authorized security owner review; no data read or flow test in this audit |
| P9-03 | P1 | POTENTIAL ISSUE | Public request-ID status lookup lacks visible requester/session ownership binding; rejection reason/redirect is returned | `routes/web.php:404-405`; `HomePageFrontendController.php:767-810`; `pendingApproval.blade.php:53-81` | Define non-disclosing, session-bound status policy; validate only in isolated environment |
| P9-04 | P2 | POTENTIAL ISSUE | Super Admin request lists and statuses are unpaginated; cards may multiply payload size | `AdminDashboardController.php:14-45, 50-62`; `InsuranceRequestsBackendController.php:19-24` | Introduce bounded/paginated contract only after ownership approval |
| P9-05 | P2 | CONFIRMED ISSUE (STATIC) | Demo quote endpoint fabricates a quote in EGP; it is not a trusted insurance price | `RealtimeFormController.php:80-120`; `routes/api.php:68-80` | Label/remove from production routing only after product and route ownership review |
| P9-06 | P2 | POTENTIAL ISSUE | Step Two client and server validation disagree on phone optionality, allowed insurance values, and zero vehicle value | `step-two-form.js:70-102`; `StepTwoRequest.php:14-26` | Agree one business contract and test both client/server validation |
| P9-07 | P2 | POTENTIAL ISSUE | Quote comparison omits selected addon totals while individual offer total updates for addons | `step-three-quotes.js:70-106`; `step-three.blade.php:128-153, 170-187` | Confirm comparison semantics with product owner; test server recomputation |
| P9-08 | P2 | POTENTIAL ISSUE | 2.5-second polling silently ignores non-2xx responses and allows overlapping calls | `pendingApproval.blade.php:55-81` | Define visible retry/backoff and single-flight behavior before testing |
| P9-09 | P2 | BLOCKED | Whether actual dashboard records contain synthetic/test data cannot be proved from source | Database not accessed; static demo routes exist | Authorized DB owner supplies sanitized, read-only evidence after incident closure |
| P9-10 | P3 | CONFIRMED STATIC overlap | Duplicate, non-identical footer CSS is loaded in the main layout; `.bcare-btn` rules overlap across global styles | `layouts/top.blade.php:52-80`; `app.js:8-12`; CSS line references in §2 | Consolidate only after visual regression baseline and asset ownership approval |
| P9-11 | P3 | POTENTIAL ISSUE | Package tabs lack observed ARIA tab semantics/selected state; runtime keyboard flow not checked | `insuranceType.blade.php:103-121, 323-350` | Keyboard/screen-reader test in authorized staging |
| P9-12 | P3 | RUNTIME UNVERIFIED | Duplicate `/test-broadcast` route declarations and unauthenticated test API routes may have environment/route-ownership implications | `web.php:84-104`; `api.php:96-104` | Inspect route ownership in an approved isolated environment; no `route:list` was run |

### Separate static-content note (not a numbered P9 finding)

The package summary contains a fixed five-star graphic and “excellent” wording in its markup; the reviewed view does not show a server-derived rating source. Classify this as **static content / authenticity unverified**, not as a CSS duplication or cascade issue. It is separate from P9-10, which concerns duplicate/overlapping CSS. Do not treat the displayed rating as a verified company rating without an approved, attributable source. Evidence: `resources\views\insuranceInformation.blade.php:55-90`.

## 10. Future Isolated Test Plan (9G/9H)

This is a plan only; none of these checks was run.

### Gate 0 — authorization and isolation

1. Close `INC-6B2-001` through the authorized database owner and obtain the approved isolation design before any DB-backed test.
2. Use a disposable, uniquely named SQLite database or isolated test database created for the run; assert the connection/database identity and refuse to proceed if it is not the expected test target.
3. Do not copy cached Laravel config, production `.env`, database dumps, customer data, or production service credentials into the test tree. Disable outbound network, queue workers, Reverb, mail, payment, and identity-provider integrations; fake only non-sensitive dependencies.
4. Use synthetic records. Do not run destructive migrations against any existing named database. Keep tests/builds/deployment separate approvals.

### Gate 1 — contracts and forms

- Feature tests for package availability, benefit-to-package validation, server price recalculation, and unavailable/empty/error states.
- Feature tests comparing Step Two client contract to server rules, including omitted phone, invalid insurance type, zero/negative/decimal vehicle value, and server-side rejection.
- Motor Step Three tests for stale/unavailable services and addons, server-side price source, addon persistence, and Step Four total calculation.
- Approval-status tests proving only the owning session can poll and that response bodies do not disclose unrelated request state; run only after an approved ownership policy exists.
- Browser E2E in isolated staging for labels, validation focus, tab keyboard semantics, loading/error states, responsive widths, RTL, reduced motion, and comparison behavior.

### Gate 2 — authorization/realtime data minimization

- Static contract assertions that public events never carry submitted form values, errors containing submitted values, credentials, or payment/authentication details.
- Auth tests for `dashboard` and `admin.live`, plus a documented decision for `client.{sid}` guest authorization.
- Ensure test/demo quote and notification endpoints cannot be mistaken for production quote/notification contracts; never send live customer data to a channel.
- Do not add a channel, event, or personal field as part of this test plan.

### Gate 3 — dashboard, DB, and load

- Test that admin list endpoints have bounded pagination, stable sorting, explicit selected columns, and authorized filters; verify status-field ownership for each dashboard.
- Compare relevant query plans and indexes on synthetic data at representative scale; examine duplicates and index selectivity without connecting to production.
- Load-test polling rates and bounded payload sizes with synthetic users; measure DB query count, p95 latency, memory, and error/retry behavior.
- Run CSS/build/E2E regression checks only after separate authorization. Produce results as evidence; do not interpret a successful build as production readiness.

## 11. Final traceability and Evidence Index

All paths below are absolute under `D:\insurance_project(2025)\tameni_last_fix`. Line numbers refer to the current source snapshot reviewed.

### Frontend and styles

- `vite.config.js:5-20, 39-80` — Vite inputs, output directory, compression/chunk configuration.
- `resources\js\app.js:3-25` — app imports, Echo, shared CSS and dependencies.
- `resources\js\admin.js:1-130` — dashboard entry/listener setup (only source-level presence assessed).
- `resources\views\layouts\top.blade.php:52-80` — direct CSS, Vite, design-system and preload order.
- `resources\views\layouts\bottom.blade.php:1-55` — direct JS/CDN stack.
- `resources\views\frontend\layout\head.blade.php:1-25` and `frontend\layout\foot.blade.php` — direct frontend assets distinct from Vite.
- `resources\views\admin\dashboard\layout\master.blade.php:1-15` — admin Vite entries.
- `resources\views\filament\hooks\realtime-scripts.blade.php:1-20`; `app\Providers\Filament\AdminPanelProvider.php:35-65` — Filament theme/auth/hook setup.
- `resources\css\bcare-core.css:118-180`; `public\css\bcare-design-system.css:266-366, 604-624` — overlapping button selectors.
- `resources\css\bcare-footer.css:2-17, 102-110, 208-230`; `public\style_files\frontend\css\bcare-footer.css:2-17, 102-110, 208-230` — repeated footer selector family and responsive rules.
- `public\frontend\assets\css\style.css:134-140, 211-220, 505-520, 990-1010`; `public\css\insurance-quotes.css:588-670` — responsive and reduced-motion source evidence.
- `resources\views\insuranceType.blade.php:89-121, 323-358, 888-916, 2067-2088` — offer states, tab markup/behavior, responsive and focus rules.
- `resources\views\pendingApproval.blade.php:26-46` — spinner/accessibility behavior.

### Forms and data contracts

- `routes\web.php:335-405` — customer package and approval routes.
- `app\Http\Controllers\Frontend\HomePageFrontendController.php:310-335, 345-420` — package retrieval, selection, relationship check, and server pricing.
- `app\Http\Requests\Frontend\InsuranceTypeRequestFormRequest.php:14-48` — package and benefit validation.
- `app\Domains\Motor\Http\Requests\StepTwoRequest.php:14-45`; `public\frontend\assets\js\step-two-form.js:1-155` — server/client validation comparison.
- `app\Domains\Motor\Http\Controllers\QuoteController.php:98-120` — Motor offer view/action source.
- `app\Domains\Motor\Actions\SubmitStepThree.php:20-83`; `app\Domains\Motor\Http\Requests\StepThreeRequest.php:10-53` — server validation, service/addon resolution, relation loading.
- `app\Domains\Motor\Actions\SubmitStepFour.php:14-67` — server-side price total.
- `resources\views\frontend\steps\step-three.blade.php:5-18, 58-153, 168-187`; `public\frontend\assets\js\step-three-quotes.js:70-106, 139-165` — display calculations, addon selection and comparison.
- `resources\views\insuranceInformation.blade.php:55-130` — summary prices and static rating markup.
- `app\Domains\Motor\Models\Quote.php:10-110`; `app\Domains\Motor\DTO\QuoteResultDTO.php:5-8, 34-60`; `app\Providers\EventServiceProvider.php:21-55`; `app\Domains\Motor\Events\QuoteCreated.php:16-39` — Quote model existence, DTO adapter reference, and limits of evidence for active use.
- `resources\views\pendingApproval.blade.php:53-81`; `app\Http\Controllers\Frontend\HomePageFrontendController.php:767-810` — status polling contract and response.
- `resources\js\composables\useHttp.js:80-133` — generic Fetch wrapper behavior.

### Dashboard, realtime, and scale

- `app\Domains\Admin\Services\DashboardStatsService.php:22-108` — Client/ClientSession statistic sources and cache.
- `app\Domains\Admin\Services\ClientQueryService.php:20-100, 103-130` — list selected columns, filters, pagination, export.
- `app\Livewire\LiveClientsTable.php:27-113, 183-223, 359-386`; `resources\views\livewire\live-clients-table.blade.php:1-5, 185-210, 365-455` — table refresh, detail state and rendered fields.
- `resources\views\livewire\live-dashboard-stats.blade.php:1-5`; `resources\views\livewire\live-clients-table.blade.php:1-5` — 10-second polling.
- `app\Http\Controllers\Backend\Admin\AdminDashboardController.php:14-62`; `app\Http\Controllers\Backend\Admin\InsuranceRequestsBackendController.php:19-55` — unbounded admin lists/status payload and summary.
- `routes\web.php:136-160, 246-285`; `app\Providers\Filament\AdminPanelProvider.php:44-65` — distinct dashboard entry gates.
- `routes\channels.php:22-55` — current private-channel authorization callbacks.
- `app\Events\FormSubmitted.php:10-70`; `app\Http\Controllers\RealtimeFormController.php:23-68, 80-150`; `routes\api.php:68-104` — public form/test endpoint contracts.
- `app\Events\NewInsuranceRequestEvent.php:10-58`; `routes\web.php:81-105` — public demo event and duplicate test route.
- `app\Events\NewInsuranceRequestCreated.php:10-55`; `public\js\filament-realtime.js:45-70` — existing private dashboard metadata/payment listener presence.
- `database\migrations\2025_11_05_122200_add_indexes_to_insurance_requests.php:11-21`; `2025_11_06_000001_add_realtime_tracking_columns_to_insurance_requests.php:75-95`; `2026_02_08_000000_add_admin_control_fields_to_clients_table.php:56-83`; `2026_02_09_200000_add_performance_indexes.php:43-63`; `2026_02_11_000002_add_missing_indexes.php:17-50`; `2026_02_13_000001_add_performance_indexes_v2.php:14-25` — relevant static index definitions.
- Existing relevant tests found but **not run**: `tests\Feature\QuoteWizardTest.php`; `tests\Feature\LiveDashboardDataTest.php`; `tests\Feature\AdminDashboardStatusSyncTest.php`; `tests\Feature\DashboardBroadcastSafetyTest.php`; `tests\Feature\Domains\Admin\DashboardStatsServiceTest.php`; `tests\Feature\Domains\Motor\SubmitStepTwoActionTest.php`; `tests\e2e\step-two-focus.spec.js`; `tests\Unit\Domains\Motor\QuoteStepCompletedEventTest.php`.

## 12. Final acceptance decision (9H)

**Phase 9 static review: COMPLETE AS A SOURCE-ONLY REFERENCE; NOT ACCEPTED AS RUNTIME, SECURITY, DATABASE, PERFORMANCE, OR PRODUCTION READINESS.**

The source establishes multiple frontend asset families, separate catalog/quote flows, meaningful client/server validation differences, unbounded dashboard reads, and high-priority data-protection concerns in existing public realtime and admin UI code. It does not establish active deployment, reachable routes, actual records, actual subscriber access, successful UI behavior, database integrity, index deployment, or performance.

No code changes, tests, builds, route enumeration, database access, realtime activation, or production action were performed. The prior incident and phase gates remain exactly as stated in §0.
