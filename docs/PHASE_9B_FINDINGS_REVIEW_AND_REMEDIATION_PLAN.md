# Phase 9B — Findings Review & Remediation Planning

**Status:** DOCUMENTATION ONLY — PROPOSED, NOT AUTHORIZED FOR IMPLEMENTATION<br>
**Reference audit:** `docs/PHASE_9_FRONTEND_FORMS_API_DASHBOARD_INTEGRITY_AUDIT.md`<br>
**Architecture reference:** `docs/ARCHITECTURE_CONSOLIDATION_AND_DECISION_REGISTER.md`<br>
**Prepared:** 2026-12-04

## 0. Governance and sequencing

This plan reviews findings P9-01 through P9-12 from the accepted Phase 9 static audit. It does not repeat the underlying source inventory or claim that any source behavior is active in production. It authorizes no code, route, data, database, asset, test, build, deployment, or realtime changes.

Project gates remain unchanged: `INC-6B2-001: OPEN`; Phase 6B2 `FROZEN`; Phase 7B `BLOCKED`; Phase 8 `NOT AUTHORIZED`; production `NOT APPROVED`. Production-data cleanup and any DB-backed work remain blocked pending the authorized database-owner report and formal incident closure.

**Order of work, if separately authorized:**

1. **Priority 1 — security and access control:** agree containment and ownership for broadcast content, request-status lookups, and personal/admin information.
2. **Priority 2 — data authenticity and business rules:** distinguish test fixtures from deployable endpoints and actual records; approve catalog/pricing/tax/rating/status authorities; reconcile validation contracts.
3. **Priority 3 — frontend assets and UX:** assign asset owners, preserve current files until dependency and visual evidence exists, then test responsive/RTL/accessibility behavior.
4. **Regression and acceptance:** only after incident closure, isolation approval, business decisions, and independent test authorization.

No phase transition follows automatically from this document.

## 1. Security Remediation Plan

### 1.1 Work packages

| Sequence | Findings | Proposed action | Required owner/evidence | Exit criterion |
|---|---|---|---|---|
| S1 — broadcast data minimization | P9-01, P9-12 | Inventory every event producer and subscriber. Specify whether the event is needed; do not send submitted form bodies, validation payloads, credentials, or payment/authentication details. Prefer a minimal, non-sensitive event contract only after purpose and authorization are approved. Decide whether demo/test broadcast endpoints belong exclusively in test/local environments. | Security/privacy owner and application owner; approved event data classification and endpoint/environment policy | Written event contract identifies allowed fields, authorized subscribers, retention/logging behavior, and test-only boundary. No new channel or additional personal field is proposed here. |
| S2 — requests and personal-data authorization | P9-02, P9-03, P9-12 | Map each route, controller, Livewire action, Filament resource, response, and export to read/create/update/delete privileges. Apply least-privilege decisions and data minimization to list/detail/export state. Define a request-owner proof for status polling that does not disclose another request’s existence, status, rejection detail, or redirect. | Security owner, privacy/data owner, dashboard owner; role-to-operation matrix and approved request ownership policy | Unauthorized and cross-request access is denied without revealing record data; each authorized operation has a named permission and audit expectation. |
| S3 — status and route boundary | P9-03, P9-08, P9-12 | Define the status endpoint contract, valid terminal transitions, status response fields, redirect policy, rate/retry behavior, and route ownership. Separately resolve duplicate/test route declarations without relying on production route probing. | Product/status owner and route owner; signed lifecycle and route register | One documented owner per route; status response is bounded and owner-scoped; retry/error behavior is explicit. |
| S4 — verification | P9-01–03, P9-12 | After S1–S3 approval, write isolated tests for unauthenticated access, role/operation boundaries, owner/non-owner status requests, response minimization, and test-route isolation. | Test owner; approved isolated test target and synthetic fixtures | Tests demonstrate the criteria in §8; no production data, Reverb, or external identity/payment service is used. |

### 1.2 Data handling constraints

- Treat all customer-submitted form values, status/rejection details, identifiers, payment information, and authentication information as restricted data.
- Do not copy, export, sample, or include customer records in test fixtures, screenshots, logs, broadcasts, or this plan.
- Any production containment decision belongs to the authorized operator/security owner. This plan does not instruct an operator to execute a production change.
- A “private” channel or authenticated panel is not by itself proof of least privilege. Access must be reviewed at route, resource, action, field, export, and event-consumer levels.

## 2. Data Authenticity Report

### 2.1 Classification and handling

| Data/source category | Current evidence state | Proposed disposition |
|---|---|---|
| Demo quote endpoint and synthetic broadcast route (P9-05, P9-12) | Static audit identifies fabricated/demo behavior; no deployment or consumer evidence | Keep clearly separated from actual insurance services. After route ownership and test coverage are approved, constrain demo behavior to test/local or remove the deployable route in a separately authorized change. Do not delete test fixtures merely because they are synthetic. |
| Existing database records (P9-09) | **BLOCKED**; no database was accessed; cannot label records real, synthetic, stale, or customer-owned | Do not delete, update, export, or classify live records from this report. Obtain a sanitized, read-only inventory from the authorized DB owner after incident closure. Preserve evidence and backups per incident procedure. |
| Insurance package catalog and benefits | Current source in code is the `Insurance` / `InsuranceBenefit` domain; commercial authenticity/contract status is not established by code | Require catalog owner, insurer/provider evidence, validity dates, and approval provenance for every product/coverage before presenting it as currently offered. |
| Motor services, features, and addons | Separate current code domain (`Service` / `Feature` / `Addon`) per accepted ADR-003 | Preserve as a distinct catalog until the business owner approves whether and how the domain relates to insurance packages. Do not infer a real provider relationship from a row or logo alone. |
| Package and Motor prices | Separate current calculation paths: `InsurancePricingService` for packages and `SubmitStepFour` for Motor | Record a signed source, currency, tax/discount rules, rounding, effective dates, and approver for each path. The current source code is not proof of approved commercial policy. |
| Static package rating claim (CONTENT-01; separate from P9-10) | The package summary shows fixed rating content; no authoritative rating source was established. This is a content-authenticity observation, not a CSS duplication finding. | Do not present a rating as factual without an attributable, current source and display permission; otherwise omit or accurately label it through an approved content decision. |
| Quote model / DTO / historical snapshots | `App\Domains\Motor\Models\Quote` exists; `QuoteResultDTO::fromQuote()` accepts and reads it. The bounded source search did not establish an application caller of that adapter or an application workflow that constructs, queries, or persists the model as an active quote lifecycle. `QuoteCreated` and listener classes exist but do not by themselves prove model use. Request-level snapshots also exist. | Preserve all artifacts. Record model existence separately from unproven operational use. Determine ownership, adapter callers, event registration, expiry, versioning, historical-price semantics, and audit trail before activating or removing quote behavior. |

### 2.2 Source-of-truth decisions required

These are proposed boundaries, not commercial approval:

1. **Insurance packages and benefits:** current code source is `Insurance` and `InsuranceBenefit`. A business/catalog owner must confirm approved products, coverage text, insurer identity, availability, and validity.
2. **Motor catalog:** current code source is `Service`, `Feature`, and `Addon`; retain its separation from the package catalog until a model owner decides otherwise.
3. **Package pricing:** `InsurancePricingService` is the current code calculation path. Confirm base price, discounts, VAT, rounding, and policy effective dates with the authorized pricing owner.
4. **Motor pricing:** `SubmitStepFour` is the current code calculation path. Confirm service/addon eligibility, tax, rounding, and the final total policy independently.
5. **Status:** do not collapse `Client.card_approval_status`, `InsuranceRequest.status`, `request_status`, and `approval_status` by name. The product/process owner must define their meanings, allowed transitions, source record, and UI mapping.
6. **Brand and logos:** require an approved brand guide, canonical insurer identity, permitted logo asset, attribution/rights evidence, and a named asset steward. Existing files are not proof of ownership or permission.

### 2.3 Data authenticity exit criteria

- Every customer-visible product/coverage has a named owner and provenance.
- Every displayed price has a declared calculation path, currency, effective date, and approved tax/discount policy.
- All fake/demo endpoints are classified as test-only or removed through an approved route change; production route reachability is verified only in an authorized environment.
- No production record is deleted or labelled synthetic without the authorized DB owner’s documented classification and incident approval.
- Ratings and logos are either evidenced/approved or not represented as verified claims.

## 3. Frontend Validation Matrix

This matrix carries forward only the contract differences and controls already recorded in the Phase 9 audit; it is not a second validation audit.

| Input/contract | Current audit observation | Proposed contract decision | Acceptance evidence |
|---|---|---|---|
| Motor phone | Browser requires a phone; server permits null but validates its format if present | Product owner decides whether optional. Keep browser and server semantics aligned; server remains authoritative | Feature cases for omitted, malformed, and valid values; browser test mirrors server cases |
| Motor insurance type | Browser restricts values to `1`/`2`; request rule is a string | Define the accepted enum and reject unknown values on the server; generate UI options from the same documented enum where feasible | Shared contract/enum tests and invalid-value rejection |
| Estimated vehicle value | Browser accepts positive integer-like text; server accepts numeric values with minimum zero | Decide zero, decimal, precision, and unit rules. Do not allow UI/server disagreement | Boundary matrix: zero, negative, decimal, large, blank, non-numeric |
| Vehicle year and other Step Two fields | Server applies required/date/integer/string constraints; client has field-specific assistance | Maintain a field-by-field canonical rule table; client checks improve usability but never replace server validation | Request validation tests plus accessible field-level error/focus checks |
| Package ID and benefit IDs | Server verifies availability and that selected benefits belong to the selected package | Preserve server relation check; disclose only safe, actionable error messages | Tests for unavailable package, duplicate benefit, and benefit from another package |
| Motor service/addon selection | Server re-resolves service and active addons; browser transmits IDs and renders prices | Server price and eligibility remain authoritative; validate stale/disabled selections and ensure displayed comparison semantics are approved | Server recomputation tests; UI comparison matches the approved definition |
| Approval status response | Public ID lookup and polling are recorded as a potential ownership/privacy concern | Define a session/owner-bound request handle and minimal status response before implementation | Owner/non-owner tests and bounded, non-disclosing errors |
| API failure handling | `useHttp.js` has normalized errors but is not proven to back every form; approval polling ignores non-2xx responses | Specify consistent empty/loading/validation/server/network states per flow, with safe retries and no sensitive detail in client messages | Simulated 4xx/5xx/network timeout tests and no silent unresolved loading state |

## 4. Customer Form Consistency Plan

1. **Approve a canonical form contract.** For each customer step, list field, type, requiredness, allowed values, precision/range, relation constraint, and error key. Product and insurance-domain owners approve business meaning; engineering maps it to the request validator and UI.
2. **Keep the server authoritative.** The server must re-check catalog availability, relation membership, price, selected addons/benefits, and status transitions at submission. Client-side checks are usability support only.
3. **Separate domain contracts.** Package (`Insurance`/`InsuranceBenefit`) and Motor (`Service`/`Feature`/`Addon`) stay separate until the domain owners approve shared semantics. A shared validation helper is not a reason to merge models.
4. **Make price presentation explicit.** Distinguish base price, optional additions, discount, tax, and total; use the approved rounding/currency policy. Decide whether comparison includes selected addons, then make every relevant UI view consistent with that decision.
5. **Make errors and loading states recoverable.** Map server validation errors to the correct field, preserve safe entered state, announce progress/errors accessibly, prevent duplicate submissions, and specify polling backoff/termination.
6. **Do not introduce a payment/authentication form flow under this plan.** Existing sensitive flows are not a target for enhancement, reactivation, or end-to-end testing here.

**Exit:** a signed rules table and tests show the UI contract agrees with server behavior for boundary and invalid cases; the tests run only after the isolation gate.

## 5. Dashboard Data Governance Plan

### 5.1 Ownership register

| Data/workflow | Candidate code source from accepted audit | Governance decision needed |
|---|---|---|
| Legacy client activity and dashboard statistics | `Client`, `ClientSession`, `DashboardStatsService` | Define metric semantics, permitted roles/fields, retention, and whether a Client statistic is appropriate for the “request” workflow |
| Insurance request processing | `InsuranceRequest` and request/card/payment relations | Define one authoritative lifecycle state per business process; distinguish approval, request, and card-review states |
| Personal details and exports | Livewire client table/detail/export | Approve purpose and minimum field set per role; remove unneeded fields from query, serialized component state, view, and export through separately reviewed implementation |
| Request list and status payloads | Super Admin controllers | Require server-side pagination, filters, stable ordering, bounded fields, and explicit response schemas |
| Realtime status refresh | Existing private dashboard events and public form event path | Document producer, subscriber, purpose, payload allowlist, authorization, retention and failure behavior; no personal form body |
| Cache | Dashboard stats and client-table caches | Document cache key dimensions, TTL, invalidation triggers, stale-data tolerance, and behavior after mutations |

### 5.2 List/query governance criteria

- Every interactive administrative list uses server-side filtering before pagination and a deterministic order with a unique tie-breaker.
- Proposed page-size policy: default **25**, maximum **100**, with cursor pagination considered for very large histories. These values are proposed and require dashboard-owner approval.
- No full-history status array or request/card collection is returned for routine refresh. Use a bounded summary contract; exact fields require authorization and privacy review.
- Sensitive fields are excluded by default from list/detail state and exports. A need for a restricted field requires explicit purpose, role, access logging, and retention approval.
- Cache keys include every filter/sort/page dimension; mutations invalidate affected entries. Automated tests prove updates become visible within the approved staleness window.
- The database owner reviews `EXPLAIN` output and actual index state on synthetic data. Migration declarations alone do not prove deployed index presence or query performance.
- CSV/export paths receive separate row limits, asynchronous-job decisions, permission checks, and audit controls; interactive pagination does not bound an export by itself.

## 6. CSS Asset Ownership Matrix

This is a proposed ownership register based on the Phase 9 asset inventory. It is not a cleanup list. Do not remove a file or library based on filename similarity, duplicate selectors, or apparent age alone.

| Asset family | Proposed owner | Entry/consumer boundary | Current duplicate/overlap note | Required decision before edits |
|---|---|---|---|---|
| Main customer global styles | Customer frontend owner | `resources/css/app.css` via `resources/js/app.js`; main `layouts.*` | `.bcare-btn` overlaps the later public design-system stylesheet | Establish intended base tokens and cascade order |
| Shared BCare footer | Brand/frontend asset steward | `resources/css/bcare-footer.css` via Vite and `public/style_files/frontend/css/bcare-footer.css` via main layouts | Active non-identical copies with overlapping `.bcare-ref-footer` selectors verified in P9-10 | Compare rendered consumers and rights/version history; choose one owner only after screenshot regression evidence |
| Main public design system | Customer frontend owner with brand approval | `public/css/bcare-design-system.css` loaded after Vite by `layouts/top` | `.bcare-btn` and variants overlap with `resources/css/bcare-core.css` | Decide whether this is canonical or a legacy compatibility layer; do not delete on name match |
| Motor frontend assets | Motor UI owner | `public/frontend/assets/css`, `public/frontend/src/css/custom`, `public/css/insurance-quotes.css`; direct `frontend.layout.*` | Separate Bootstrap/RTL family and page-level quote styles | Record exact view consumers and test the full journey at target widths |
| Traditional admin dashboard | Admin UI owner | `resources/css/admin.css` + `resources/js/admin.js` through admin Vite layout; some older pages load app bundle too | Multiple dashboard templates may share global styles | Map each admin view to one approved layout and required assets |
| Filament panel theme/hooks | Filament owner and security owner | `resources/css/filament/admin/theme.css`; Filament provider hook/public listener | Separate theme and existing realtime hook | Review panel theme and listener ownership together; no event/channel expansion |
| Direct JavaScript and vendor files | Frontend owner per page family | `style_files/frontend/js`, `public/frontend/assets/js`, CDN and public utilities | Same library may appear in multiple stacks | Inventory version, consumer, integrity/update policy, and ownership before deduplication |

**No deletion or migration is proposed now.** For each candidate consolidation, first capture file hash and consumers, then establish behavior with approved visual and functional evidence, verify licenses/brand rights, and only then request an implementation decision.

## 7. Isolated Regression Test Plan

No tests, builds, browser checks, routes, or database operations were run for this plan. Execution requires the incident and isolation gates to be independently cleared.

### Gate A — prerequisites

- Written incident closure from the authorized DB owner.
- Approved disposable test target with an identity assertion that fails closed if any unexpected DB/config is loaded.
- No copied cached configuration, production `.env`, production dump, customer data, or production credentials.
- External network, mail, payment, identity-provider, queue, and Reverb dependencies disabled or replaced with safe test doubles; do not publish customer data.
- Synthetic data only, with cleanup limited to explicitly named test artifacts.

### Gate B — security and data authenticity

- Verify public broadcast payloads contain no submitted form content or sensitive fields; verify channel authorization for any retained private consumer.
- Verify roles against a route/action/field matrix; test owner versus non-owner request-status access and non-disclosing failures.
- Verify test/demo endpoints are unavailable outside their approved environment and cannot be mistaken for real prices/services.
- Verify every visible product, coverage, price, tax, rating, and logo has approved provenance; otherwise assert it is not presented as verified.

### Gate C — forms and dashboard behavior

- Contract tests for each approved field rule and boundary; API/HTML tests for 422, 403, 404, server error, empty results, and timeout.
- Verify the server recomputes package/Motor prices from authoritative records and refuses stale or ineligible selections.
- Verify one approved lifecycle source drives each displayed status and that transitions update all dependent views consistently.
- Verify pagination, filtering, stable ordering, maximum page size, response schema/size, export limits, and authorization.
- Verify cache invalidation after synthetic mutations and that keys separate filter/page states.

### Gate D — visual, accessibility, and performance

- Capture reference screenshots before any asset change; compare main package, Motor quote, pending status, admin dashboard, and Filament pages.
- Test RTL Arabic and LTR English where supported at widths around **360, 390, 575/576, 640, 768, 992, 1200, and 1440 px**, plus zoom and narrow viewport overflow. These are proposed coverage points, not proof of current support.
- Keyboard-only and screen-reader review for tabs, forms, alerts, drawers/dialogs, pagination, loading states, focus restoration, and error associations. Check reduced-motion and contrast.
- Test CSS/JS regressions only after asset ownership and approval; no broad stylesheet removal during these checks.
- Review query plans on synthetic data and monitor query count, p95 latency, response bytes, memory, and cache behavior.

### Browser test matrix (plan only)

Run only in an authorized local/isolated staging environment after Gates A–D are approved. Use synthetic catalog/request records, test-only accounts, and deterministic stubs; never use customer records or production service credentials.

| Page/journey | Browser coverage | Expected evidence |
|---|---|---|
| Insurance package list and summary | Available/empty/error catalog states; package and benefit selection; price summary; unsupported/unverified rating is not presented as verified | Screenshots at approved viewports; keyboard/ARIA results; submitted synthetic IDs and displayed server result |
| Motor Step Two | Valid, invalid, boundary and optional fields; client and server errors; focus to first invalid field; return from server validation | Browser recording or sanitized screenshots; exact field/error matrix; no submitted personal data in artifacts |
| Motor offers and comparison | Sort, budget filter, empty filter result, addon display total, comparison limit, clear/submit, duplicate submission prevention | Comparison rows match the product-approved total definition; server response remains authoritative |
| Approval waiting page | Pending state, approved/rejected state, network interruption, non-2xx response, delayed request and retry/termination | No cross-request data; no indefinite silent state; no overlapping request behavior after the policy is approved |
| Admin dashboard and request lists | Pagination, server-side filters, stable ordering, loading/empty/error states, role-restricted views, detail drawer and export boundaries | Synthetic-only pages; max page-size and payload evidence; sensitive-field allowlist verified |
| Filament and asset stacks | Correct theme/assets on supported panel routes; no unapproved duplicate style regressions | Before/after screenshots, loaded-asset inventory and console/network error log with secrets removed |

For each page, exercise both Arabic RTL and supported English LTR. Use the viewport points from Gate D, keyboard-only navigation, focus visibility/order, zoom, reduced motion, contrast, screen-reader announcements, image alternatives, and overflow. A visual pass requires a named reviewer and approved accessibility target; a screenshot alone is insufficient.

### Integration test matrix (plan only)

Use the framework’s isolated test configuration with a newly created disposable database and synthetic fixtures. Fake outbound integrations, queueing, mail, payment/identity services, and broadcasting transport. Assert event contents without connecting to or publishing to Reverb.

| Boundary | Integration scenario | Pass condition |
|---|---|---|
| Package catalog → selection → price snapshot | Load synthetic active/inactive packages; submit valid and invalid benefit IDs; update catalog price between display and submit | Only currently available package-owned benefits are accepted; persisted price is recomputed by the approved server policy |
| Motor catalog → selection → total | Submit stale service, inactive addon, valid selection, and duplicate IDs | Server rejects unavailable choices and computes the stored total from current service/addon data, not browser-supplied prices |
| Customer validation | Submit missing, malformed, boundary and unsupported values through the actual HTTP/form boundary | Server rules match the approved contract; validation response maps to the browser’s field-level handling |
| Request status → dashboard | Exercise allowed and disallowed lifecycle transitions with different synthetic request owners | One approved status source drives the relevant view; a non-owner cannot infer another request’s existence or details |
| Admin authorization → list/detail/export | Test each role against route, action, field, filter, pagination, and export | Least-privilege matrix is enforced; response fields are allowlisted; limits and stable order hold |
| Broadcast producer → payload | Dispatch event fakes from synthetic form submissions and test failure cases | Public payloads contain no submitted content or raw validation payload; any retained private event matches its signed allowlist |
| Cache → mutation → refresh | Query multiple filters/pages, mutate a synthetic record, query again | Cache keys do not collide across filter/page states and invalidation meets the approved staleness window |
| Demo/test routes → environment boundary | Exercise test-only routes under test config and verify route policy in the isolated app | Test/demo behavior cannot act as an accepted production offer or leak submitted data; production route state is checked only after deployment authorization |

### Browser/integration execution report template

When separately authorized, retain: build/commit identifier, environment identity (no secrets), browser/version, synthetic data fixture version and counts, executed case IDs, pass/fail, screenshots with synthetic data only, response-size measurements, test logs with personal data and credentials redacted, and known limitations. Do not retain session cookies, request bodies containing real user data, or production endpoints in evidence.

## 8. Acceptance Criteria

All criteria are proposed. No numeric performance SLO is established by the static audit. Capacity thresholds require an approved workload, environment, and baseline before they can be used for acceptance.

| Area | Proposed acceptance criterion | Evidence required |
|---|---|---|
| Broadcast privacy | No public event contains submitted form bodies, personal identifiers, credentials, payment/authentication details, or raw validation payloads | Event contract review and tests on synthetic payloads |
| Authorization | Each route/action/field/export has an explicit least-privilege rule; unauthorized and non-owner requests fail without revealing record existence/details | Signed access matrix and isolated feature tests |
| Data authenticity | Product, coverage, provider, price, tax, discount, rating, and logo source/approval/effective date documented; demo data cannot be presented as a real offer | Approved source register and environment/route test |
| Validation | UI and server accept/reject the same documented field cases; server independently enforces relations and pricing | Contract matrix plus server and browser test results |
| Status governance | Each workflow has named canonical status field, transitions, owner, and UI mapping; no ambiguous status drives an approval decision | Signed lifecycle/state mapping and transition tests |
| Pagination/filtering | Every interactive list filters server-side before pagination; stable order includes a unique tie-breaker. Default 25 / maximum 100 remains a **proposed policy**, subject to per-endpoint review and owner approval | Query tests and response examples |
| Bounded payloads | No full-history request/status/card payload for routine refresh. Set a byte cap per endpoint only after measuring the approved response schema at maximum page size; 512 KiB is not an accepted SLA | Serialized response-size report, maximum-row fixture, and privacy field allowlist |
| Query plans/indexes | Review `EXPLAIN`, deployed indexes, rows examined, and sort behavior at representative synthetic scale. A full scan is not automatically a failure for a small table; unexplained expensive scans at the approved data volume require disposition | Database-owner-reviewed query-plan evidence with dataset size and engine/version |
| Memory and load | Establish expected peak workload, request mix, data volume, and deployment limits before selecting concurrency, latency, error-rate, or memory thresholds. Report p50/p95/p99, throughput, errors, peak memory, and query metrics against an approved baseline/SLO | Isolated load report with environment, data volume, baseline, targets, and limitations |
| Cache consistency | Every filter/page has isolated cache identity; approved mutations invalidate relevant caches within the agreed staleness window | Automated cache-key/invalidation tests |
| Visual assets | Every page family has a named CSS/JS owner; overlapping selectors are either removed by an approved change or explicitly documented; no file is removed by name similarity alone | Ownership sign-off, dependency map, before/after screenshots |
| RTL/accessibility | No blocking layout overflow at approved viewport matrix; keyboard focus/order and error announcements work; reduced motion is honored; target accessibility standard is named and reviewed | Manual accessibility checklist and browser evidence |
| Regression gate | Relevant feature/E2E tests pass on the isolated target; no production DB, external secret, or real personal data is used | Reproducible test report and isolation logs |
| Production readiness | This plan alone cannot satisfy deployment approval; incident closure and separate security, DB, operational, and product acceptance remain prerequisites | Independent signed approvals; no implied approval here |

### 8.1 Review of provisional performance numbers

The earlier figures (**50 concurrent users for 10 minutes, p95 below 750 ms, error rate below 1%, memory growth below 10%, and 512 KiB per JSON response**) are **withdrawn as acceptance thresholds**. They were not derived from an agreed production workload, SLO, host/database profile, or measured baseline. They may be retained as candidate smoke-test inputs only if the operations owner explicitly approves them; passing them would not establish production readiness.

The **25 default / 100 maximum** page-size proposal is retained as a provisional design bound, not a measured performance guarantee. It must be confirmed against each list’s fields and use case. Response-byte limits should be set per endpoint from the approved field allowlist and serialized maximum-page fixture.

Before any authorized performance run, the operations owner should approve:

1. environment and resource limits (application workers, CPU/memory, database engine/connections);
2. synthetic dataset sizes and endpoint mix, based on a sanitized workload forecast rather than production data copied into test;
3. expected peak and headroom scenario, duration, warm-up, and cache state;
4. endpoint-specific latency/error SLOs and maximum response bytes;
5. memory metric and sampling boundary (per worker/process and whole service), plus permitted limits;
6. query-plan review criteria and cache-staleness window.

Until these inputs are approved, performance acceptance is **BLOCKED**. The report can still verify structural conditions—bounded pagination, server-side filtering, deterministic ordering, response field allowlists, and cache invalidation—in an isolated test, but must not convert those checks into a claim of capacity or readiness.

## 9. P9-01–P9-12 Disposition Register

| Finding | Plan mapping | Priority | Current disposition |
|---|---|---:|---|
| P9-01 — public form payload broadcast | S1, Gate B, §8 privacy | 1 | Review first; no payload/channel changes in this task |
| P9-02 — sensitive data in admin table/detail | S2, §5.1 personal-data governance, §8 authorization | 1 | Access and minimum-field review first; no records inspected |
| P9-03 — request status lookup ownership | S2–S3, §3 and Gate C | 1 | Requires approved owner-bound lifecycle policy |
| P9-04 — unbounded admin lists/statuses | §5.2, Gate C, pagination/payload criteria | 2 | Proposed bounded-list policy; not implemented |
| P9-05 — fabricated demo quote | §2, Gate B, data authenticity criterion | 2 | Separate demo endpoint from actual service; route change pending approval |
| P9-06 — client/server validation differences | §3–4, Gate C | 2 | Business contract first; no validators changed |
| P9-07 — addon comparison discrepancy | §4 and Gate C | 2 | Product must define comparison total semantics |
| P9-08 — polling error/overlap | S3, §4, Gate C | 1 | Define retry/backoff and terminal behavior after ownership decision |
| P9-09 — real versus synthetic DB data unknown | §2.1 and Gate A | 2 / BLOCKED | DB owner evidence required; no DB access or deletion |
| P9-10 — duplicate/overlapping CSS | §6, Gate D | 3 | Owner and visual baseline before any consolidation |
| P9-11 — tab semantics/accessibility | §6, Gate D, §8 accessibility | 3 | Test in authorized browser/staging |
| P9-12 — duplicate/test routes | S1–S3 and Gate B | 1 for access review; route cleanup itself is pending | Route owner/environment decision required; no `route:list` or HTTP probe |

### 9.1 جدول المطابقة بين الملاحظة والطبقة ومخرج الخطة

| المجال/الملاحظة | طبقة الواجهة أو المصدر | موضعها في التدقيق الساكن | موضع المعالجة/التحقق المقترح | التصنيف |
|---|---|---|---|---|
| محتوى النماذج والبث | Form/API → event/channel | تقرير Phase 9 §7، P9-01 | S1، Gate B، §8 خصوصية البث | P9-01؛ أولوية 1 |
| صلاحية عرض بيانات الطلب والعميل | route/controller/Livewire/resource | تقرير Phase 9 §6–7، P9-02/P9-03 | S2–S3، §5.1، Gate B–C | P9-02/P9-03؛ أولوية 1 |
| Pagination وحجم القوائم | controller/query → JSON/Blade | تقرير Phase 9 §6 و§8، P9-04 | §5.2، Gate C، معايير الصفحات والحمولات | P9-04؛ أولوية 2 |
| الخدمات والأسعار التجريبية | API/catalog/pricing | تقرير Phase 9 §4.2، P9-05/P9-09 | §2، Gate A–B | P9-05/P9-09؛ أولوية 2 أو محجوبة |
| مطابقة تحقق الواجهة والخادم | form JS/Blade → FormRequest/Action | تقرير Phase 9 §4–5، P9-06/P9-07 | §3–4، Gate C | P9-06/P9-07؛ أولوية 2 |
| حالة الطلب والاستطلاع | waiting view → status endpoint | تقرير Phase 9 §4–5، P9-03/P9-08 | S2–S3، Gate C | P9-03/P9-08؛ أولوية 1 |
| ملكية ملفات CSS/JS وتكرارها | layout/Vite/direct assets | تقرير Phase 9 §1–3، P9-10 | §6، Gate D | P9-10؛ أولوية 3 |
| التقييم الثابت الظاهر للمستخدم | نص/markup محتوى | تقرير Phase 9 §9، الملاحظة المستقلة؛ ليس ملاحظة CSS | §2.1، CONTENT-01، معيار أصالة المحتوى | CONTENT-01 مستقل عن P9-10 |
| تبويب الوصول وRTL/Responsive | Blade/JS/CSS/browser | تقرير Phase 9 §2.2، P9-11 | Gate D، مصفوفة المتصفح، معيار الإتاحة | P9-11؛ أولوية 3 |
| وجود `Quote` مقابل استعماله | Eloquent model/DTO/events/call sites | سجل القرار المعماري ADR-010 وARCH-13؛ تقرير Phase 9 §1.2/§11 | §2.1، قرار الاحتفاظ، ومراجعة المستهلكين قبل أي تغيير | QUOTE-01؛ model موجود والاستخدام التشغيلي غير مثبت |
| حوكمة التوجيه التجريبي | route/environment boundary | تقرير Phase 9 §4.2/§11، P9-12 | S1–S3، Gate B | P9-12؛ أولوية 1 للمراجعة |

## 10. Unresolved decisions and final disposition

1. Which business owner approves each insurance product, coverage, Motor service, addon, and logo?
2. What is the authoritative commercial policy for currency, VAT, discount, rounding, effective date, and quote expiry in each domain?
3. Which status field represents request approval, which represents card review, and what transitions are allowed?
4. Which roles need which personal fields, and which fields must never appear in admin list/detail/export state?
5. Are the demo APIs/routes required for local testing, and what environment guard/route owner will keep them out of customer-facing production?
6. What response-size, concurrency, latency, memory, and accessibility-standard targets should the relevant owners sign off?
7. Who owns the BCare brand guide, insurer logo rights, and long-term CSS/JavaScript assets for each layout family?

**Disposition:** P9-01–P9-12 are mapped to a proposed remediation sequence and test gates. All remediation remains **PROPOSED — PENDING APPROVAL**. No finding is marked fixed or closed; no production, database, code, asset, or realtime action was taken.
