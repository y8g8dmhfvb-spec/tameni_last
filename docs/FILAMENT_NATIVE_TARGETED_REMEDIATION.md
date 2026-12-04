# Filament Native — Targeted Remediation Record

**Baseline captured:** 2026-12-04, before the targeted edits in this record<br>
**Repository:** `D:\insurance_project(2025)\tameni_last_fix`<br>
**Branch / HEAD:** `main` / `d36df537b89bc07a915e3312352c383a361ef6f7`

This record preserves the Git and SHA-256 snapshot from task entry. It is scoped to the requested Filament workstreams; it is not a new project-wide architecture audit.

## A. Source integrity snapshot

At baseline, Git reported **67 paths**: 40 tracked modifications, 9 tracked deletions, and 18 untracked files. There were no staged changes, so the Index matched HEAD. No force restore, deletion, staging, or commit was performed.

The manifest below records SHA-256 for the 58 files that existed at baseline. The 9 deleted paths are listed separately because no working-tree bytes were available to hash. The snapshot predates the PHPUnit repair and this report; the current `phpunit.xml` now matches HEAD, and this report is a new untracked file.

After remediation, HEAD is unchanged and the Index remains unstaged. The current Working Tree comparison contains 46 modified tracked files and 9 deleted tracked files, plus 24 untracked files (79 status entries total); these include outputs created during remediation. `origin` matches the supplied repository URL. No commit, push, force restore, or deletion was performed.

### Baseline tracked modifications (40)

```text
app/Events/FormSubmitted.php
app/Filament/Resources/InsuranceResource.php
app/Filament/Resources/InsuranceResource/Pages/CreateInsurance.php
app/Filament/Resources/InsuranceResource/Pages/EditInsurance.php
app/Http/Controllers/Backend/Admin/AdminDashboardController.php
app/Http/Controllers/Backend/Admin/AdminLiveController.php
app/Http/Controllers/Backend/Admin/InsuranceBackendController.php
app/Http/Controllers/Backend/Admin/InsuranceRequestsBackendController.php
app/Http/Controllers/Frontend/HomePageFrontendController.php
app/Http/Requests/Backend/Insurances/StoreInsuranceFormRequest.php
app/Http/Requests/Backend/Insurances/UpdateInsuranceFormRequest.php
app/Http/Requests/Frontend/CardOwnershipRequestFormRequest.php
app/Http/Requests/Frontend/CardOwnershipSecertNumberRequestFormRequest.php
app/Models/Client.php
app/Models/Insurance.php
app/Models/InsuranceRequest.php
app/Models/InsuranceRequestCard.php
app/Providers/Filament/AdminPanelProvider.php
composer.json
composer.lock
database/seeders/InsuranceSeeder.php
phpunit.xml
public/style_files/backend/dist/js/sidebarmenu.js
resources/css/filament/admin/theme.css
resources/views/admin/dashboard/layout/sidebar.blade.php
resources/views/admin/index.blade.php
resources/views/admin/insurance_requests/trashed.blade.php
resources/views/admin/insurances/create.blade.php
resources/views/admin/insurances/edit.blade.php
resources/views/admin/insurances/index.blade.php
resources/views/admin/insurances/show.blade.php
resources/views/admin/insurances/trashed.blade.php
resources/views/admin/layouts/top.blade.php
resources/views/cardOwnership.blade.php
resources/views/cardOwnershipSecertNumber.blade.php
resources/views/insuranceInformation.blade.php
resources/views/insuranceType-enhanced.blade.php
resources/views/insuranceType.blade.php
routes/web.php
vite.config.js
```

### Baseline untracked files (18)

```text
app/Filament/Pages/Dashboard.php
app/Filament/Widgets/InsuranceRequestStats.php
app/Filament/Widgets/RecentInsuranceRequests.php
app/Services/InsuranceLogoResolver.php
app/Services/InsuranceLogoService.php
docs/ARCHITECTURE_CONSOLIDATION_AND_DECISION_REGISTER.md
docs/LARAVEL_NATIVE_CONVERSION_VERIFICATION.md
docs/LARAVEL_NATIVE_PREVIEW_ACCEPTANCE_REVIEW.md
docs/PHASE_9B_FINDINGS_REVIEW_AND_REMEDIATION_PLAN.md
docs/PHASE_9_FRONTEND_FORMS_API_DASHBOARD_INTEGRITY_AUDIT.md
resources/css/reference-dashboard.css
resources/js/reference-dashboard.js
resources/views/admin/dashboard/reference.blade.php
resources/views/components/admin/reference/empty-state.blade.php
resources/views/components/admin/reference/stat.blade.php
resources/views/pendingApproval.blade.php
tests/Feature/InsuranceLogoLifecycleTest.php
tests/Feature/InsuranceOffersPreviewTest.php
```

### Baseline tracked deletions (9)

```text
app/Http/Controllers/Frontend/GeoCheckController.php
app/Http/Middleware/CustomerAvailabilityMiddleware.php
app/Services/GeoLocationService.php
config/geolocation.php
database/seeders/TestSuperAdminSeeder.php
resources/js/geoCheck.js
resources/views/admin/insurance_requests/index.blade.php.backup
resources/views/pages/service-unavailable.blade.php
tests/Feature/CustomerAvailabilityTest.php
```

### Baseline SHA-256 manifest (58 existing files)

Hashes are uppercase SHA-256 of baseline working-tree bytes.

```text
app/Events/FormSubmitted.php	01A7BF4762142029443CACA1C5F7ACA90F72A72EADC142142A9C09295EF065C7
app/Filament/Pages/Dashboard.php	204FEC8C9E9F21CC6467F6D2C70DA7DD00346631FB5CC954E0460D74B5598FD3
app/Filament/Resources/InsuranceResource.php	F0E1EE8FC778A00B3B42A4EF6A91023B2C1EA81822C474802612AC6895BAC23C
app/Filament/Resources/InsuranceResource/Pages/CreateInsurance.php	7C4E50E5C15BFB116A7A92434AD99976F2D2C1A4E9ECC9B915D1417F7FCCA728
app/Filament/Resources/InsuranceResource/Pages/EditInsurance.php	3B0AC6C876A1DC3618CC4EBE37542DAC3E2797D0F71222D27F5F09B5C772ABF0
app/Filament/Widgets/InsuranceRequestStats.php	88384280F47BEEB48BD2ED31B9827679C9941B4C4B57F6E78484538501A4CCA3
app/Filament/Widgets/RecentInsuranceRequests.php	2E417CFBC671AC7F05783A929C90E7104C3F36B102489BCFB22E53D6CBB9A331
app/Http/Controllers/Backend/Admin/AdminDashboardController.php	0D3F8A7D0D2A6364D3311370CCFC97DC7420458A49F757385CC77F4A57AB6B93
app/Http/Controllers/Backend/Admin/AdminLiveController.php	19B83E613FD4DC20B7987D9C9DFCE08B3FF6F51A0B7A0AECBD38E4B871B94C0C
app/Http/Controllers/Backend/Admin/InsuranceBackendController.php	43196B8A96A28257178A93322FFF3A145816669F64E5992073AAE68115953E60
app/Http/Controllers/Backend/Admin/InsuranceRequestsBackendController.php	0454DCFB4465841B8201A59F50092DF5CFB50E4A2AEE6C29914DBD6166A5BEC0
app/Http/Controllers/Frontend/HomePageFrontendController.php	BD2930CC915E376AE33B697EB342613A72FFE6C697ACCC4A6DB4DDA0ECDE3AE5
app/Http/Requests/Backend/Insurances/StoreInsuranceFormRequest.php	4E774256A319E3E1004C4DD5890DFE2587BCA64EF854DD5864D6EF3D04BB6DB2
app/Http/Requests/Backend/Insurances/UpdateInsuranceFormRequest.php	F5F3DF6F736BFA430FE88D64AD6210467A060504472E2B2DD96CB16DD224E9E8
app/Http/Requests/Frontend/CardOwnershipRequestFormRequest.php	474E2E41A4B0860E4BC21620B7C6D810036B85D8D92D0A5E305D5B317F965080
app/Http/Requests/Frontend/CardOwnershipSecertNumberRequestFormRequest.php	EEBAB7BAB9D2279A3D3C0B75521C76CE3ECF8E07D6568817FB599B22189B5826
app/Models/Client.php	44810241AA71C8AA148BB813270D53CB3A31DAB603420002A4C3063D4FF19B02
app/Models/Insurance.php	F048DF7845195BCE72EA5400BD0EA1BCE8F6C1A34FA65891807071CCCEAC5849
app/Models/InsuranceRequest.php	16B00B786D1F03800B6FA6838BFC4A8AFF54EA2563816655699C13EC476010AE
app/Models/InsuranceRequestCard.php	1EC3E0BF86050C4BFC4280BFD6DB62E8E03A3FF728AF365889BA61DFD74C6028
app/Providers/Filament/AdminPanelProvider.php	8CF383637D386BFC13AB174A47A85586458CCC3D9442A18562B1E1A5745CD3D0
app/Services/InsuranceLogoResolver.php	656BD35D66EED1D24A85C3EBFAEA03914177EDC118B94B2C7648280C22B394DB
app/Services/InsuranceLogoService.php	2FDFF54BB6EBABCF568E63C33826E3206B4E5FA55D750B592A82F2D64EC071B3
composer.json	836165A9CB9EE7BA3CDAA4BD0BA637CE3FEC5665C3D2EF9B8B4B9553460C3883
composer.lock	890749CDEAE223C02DB30426A8450F8CC012960B552EAF7D8DC953EF70D57C37
database/seeders/InsuranceSeeder.php	1E89F5326F8AE13CA1A7040AE109B0CE5610088BA639DBCEB035D805E709541B
docs/ARCHITECTURE_CONSOLIDATION_AND_DECISION_REGISTER.md	73A84D9E7566FFC868736167C4D2E7CE311E50E279E46C232B3C24293583D6AC
docs/LARAVEL_NATIVE_CONVERSION_VERIFICATION.md	A6F885E1B150D094B3570D529CEA372CC5BFF69EB3F900FD324ADE5867E7D001
docs/LARAVEL_NATIVE_PREVIEW_ACCEPTANCE_REVIEW.md	2656116B7B0C6A4587064F8B3F71CD9FEF22B12FD9A08D0CC2510571B49C360A
docs/PHASE_9_FRONTEND_FORMS_API_DASHBOARD_INTEGRITY_AUDIT.md	41C5302969AB781F73FB7644DA95B4644BB43A6E3B7B0F2EF3E21926B6320958
docs/PHASE_9B_FINDINGS_REVIEW_AND_REMEDIATION_PLAN.md	CCD0CF7E12C88E3FD6FF66BEC969E617DEAFDFB6C747D92259BE926021EECB3E
phpunit.xml	90215C9D8A6F7411F2EAF8150B57C6B4C2872B8A5D6AA0C1DD0A30FC413ADFAF
public/style_files/backend/dist/js/sidebarmenu.js	49F420C8E9402953DDFBA466309CEC2DFE2C27B7D65356B8B75ABD771E10142B
resources/css/filament/admin/theme.css	290AD1A4455479F2FD56BBDC028294680103024CE5E67E41BD698AFEA8047828
resources/css/reference-dashboard.css	33A80CF884540090546B07309793DC3DB2C01558D731262F541FD4AE5B567F11
resources/js/reference-dashboard.js	BB2EFECD1653D84EF697CB6E9BF59B55896C6816C477A675CA371FC286D6D5F7
resources/views/admin/dashboard/layout/sidebar.blade.php	2B4368C4683363E49269C5E4221D39137C630DAC766B8719B882BACE95980AA0
resources/views/admin/dashboard/reference.blade.php	D19899DBAF4B9828701F73C582BD6F61DF3829E41A31CD15F89D7CFA7D4EFCA5
resources/views/admin/index.blade.php	13216A953AB5D4FDE5EB477114472B17232039E0C97FCECAB32B2E084BEF17AD
resources/views/admin/insurance_requests/trashed.blade.php	86F539109D91C1C76F78513363D38664793B94C0E3DA62EF455CF66A27BBB399
resources/views/admin/insurances/create.blade.php	895CD294F0A903A244B25C35F5128EA67B4F8F9B76395E2030C6043A5B7E449F
resources/views/admin/insurances/edit.blade.php	C24A0616354DCC6567B3F3F9ED33A87E296AA2553B84884A5C45C1A101E831EE
resources/views/admin/insurances/index.blade.php	56F2C517698F3F7F55E4F5C986EFAE924CCFEFC648BF96E1DE73676D8FF828CA
resources/views/admin/insurances/show.blade.php	FD89889DEFE2D0D82A19F4C7E782B892FDC843E9E91BC72B541F4527A7F001BF
resources/views/admin/insurances/trashed.blade.php	86F539109D91C1C76F78513363D38664793B94C0E3DA62EF455CF66A27BBB399
resources/views/admin/layouts/top.blade.php	B03D1952866813D7B2F41F7245B622EB11C1490B53F19BC912E1C1F7697FA442
resources/views/cardOwnership.blade.php	894E9A4176CC5A0E83C6148BBE92E6D1072CB578AD499136B9F4E05B0BAB44EA
resources/views/cardOwnershipSecertNumber.blade.php	5342AC245872E890CFB3BD5D022316AFC9921D13D8D29F541EA18B57F62D25A7
resources/views/components/admin/reference/empty-state.blade.php	17E55E42EEF4B77489BDC809DF4462ADFA2592155D25CF8F19F809431C17673A
resources/views/components/admin/reference/stat.blade.php	D6A745043B5E38DD7DB1E881337C458A9D986D8064E471A34E8F5D1CEC45030A
resources/views/insuranceInformation.blade.php	BFB1E1355751A59DBBF9BCD94A15AA2639233179E2B3F8DCAC37A46AE1ED7C25
resources/views/insuranceType-enhanced.blade.php	E2C85B3D6AD4B9A89D2A3103E0C98B81E8214EA619711F6CC874E57BEF00D3FD
resources/views/insuranceType.blade.php	7DEFA64066E74EC09F13FE195A5EE182D6E959A09CAD7B2A17403C79ADA39F68
resources/views/pendingApproval.blade.php	831FECE764577670084B96F66B40F1259555F6662A509029FE6BEEDD81AEAFF8
routes/web.php	1858A6F4441223FB6CA4CBFE0C362DAD4826C27921D2FBCD926BFB98EAC44398
tests/Feature/InsuranceLogoLifecycleTest.php	97FF030F4C014727CBFDA1ABC8B3E9F25FFAFFE44C509BEDC6C5E5F0938EF056
tests/Feature/InsuranceOffersPreviewTest.php	0ACF16F47E52923B6379044B85E1722BFD52620FF7F53856804088AF924E7787
vite.config.js	8F350709E8DBDB819D16482623F6561F3CA42C753F52B248FCCADD52BBBCB371
```

### `InsuranceRequestResource.php` preservation note

The file was clean against both Index and HEAD at task entry. There is no Git diff or revert commit showing a code rollback. The previous work instruction explicitly preserved the existing sensitive resource; implementation therefore left it unchanged rather than completing a security-sensitive edit. Git alone cannot prove whether an unsaved or transient edit occurred before this snapshot.

Its task-entry working-tree SHA-256 was `26F4FA7E42730DD0A77311B0026F5773630BB0594A5569399FC4E5D94C01EA0E`. The file was changed only after the current request explicitly authorized P9 remediation.

## B. PHPUnit configuration

At task entry, `HEAD` and the Index both contained the valid XML configuration. Only the working-tree copy had the Arabic Markdown task text inserted before the XML declaration, followed by a literal `&#x20;`. The inserted text matches the task content supplied with the file. Git establishes that it was a working-tree-only change; it cannot establish which process or person inserted it.

The prefix was removed without changing the original XML configuration. The file now parses with document root `phpunit`, has SHA-256 `4A19952E9BE02E1A388DB16CD8C41DCE2D2796CEA4E365139488301AE335CD1C`, and `git diff HEAD -- phpunit.xml` is empty. This was validated with an XML parser only. No tests, Artisan commands, or database connections were used.

## C. Resource security

### P9-01 — public form broadcast

**Source-level remediation applied.** [FormSubmitted.php](../app/Events/FormSubmitted.php#L7) is now a local Laravel event and no longer implements `ShouldBroadcast` or declares a public channel. [RealtimeFormController.php](../app/Http/Controllers/RealtimeFormController.php#L43) no longer passes submitted bodies or validation errors into the event; its public `/api/forms/notify` handler now returns HTTP 410 instead of broadcasting caller-supplied messages. No `realtime-forms` broadcast path remains for this event. The previous removal of the Filament render hook remains a separate client-listener change.

**Verification:** PHP syntax passed. `FormSubmittedSecurityTest` was added but not run. Do not re-enable broadcasting until a private, authorized channel and allowlisted event schema are separately approved.

### P9-02 — admin secret fields and operations

**Source-level remediation applied to the reviewed surfaces.**

- [ClientQueryService.php](../app/Domains/Admin/Services/ClientQueryService.php#L20) now selects an explicit non-secret column allowlist for table and drawer data. [LiveClientsTable.php](../app/Livewire/LiveClientsTable.php#L177) limits drawer queries and authorizes detail, export, block, and delete operations with `manage-clients`.
- [live-clients-table.blade.php](../resources/views/livewire/live-clients-table.blade.php#L150) no longer renders card numbers, CVV, expiry, card passwords, or Nafath credentials. The drawer omits card and Nafath credentials; the CSV export remains limited to its existing non-secret columns.
- [InsuranceRequestResource.php](../app/Filament/Resources/InsuranceRequestResource.php#L1) no longer includes card/PIN/verification fields in its form or table. [InsuranceRequestPolicy.php](../app/Policies/InsuranceRequestPolicy.php#L8) is registered in `AuthServiceProvider`: active dashboard users may view; mutations require `super_admin` or the existing `manage-clients` permission. Custom approval/rejection/completion/bulk-approval actions authorize each record.
- Focused unit tests were added for policy decisions and secret-column exclusion; they were not run.

This is not a storage-removal or full legacy-admin audit. Sensitive values may still exist in the database, and other legacy controllers/views were not changed by this targeted pass.

### P9-03 — request-status ownership

**Source-level remediation applied.** [HomePageFrontendController.php](../app/Http/Controllers/Frontend/HomePageFrontendController.php#L651) binds the request ID to the browser session after payment submission. The pending page validates the same binding, and [checkApprovalStatus](../app/Http/Controllers/Frontend/HomePageFrontendController.php#L781) checks it before querying the request. Missing/mismatched bindings and nonexistent records receive the same generic 404 response; only the bound session receives status, rejection, or redirect details.

**Verification:** `PendingApprovalStatusOwnershipTest` was added to check the no-binding response without a database read; it was not run. The complete owner flow and cross-session behavior remain runtime-unverified.

## D. Visual component boundary

Filament Resources, Pages, Widgets, Blade Components, and Livewire remain the implementation base. Reusable visual candidates are the reference stat tile in [stat.blade.php](../resources/views/components/admin/reference/stat.blade.php#L1), the empty state in [empty-state.blade.php](../resources/views/components/admin/reference/empty-state.blade.php#L1), and the palette, spacing, typography, and status treatment in [reference-dashboard.css](../resources/css/reference-dashboard.css#L1), adapted as native Blade/Filament components.

Do not reuse the disabled search, placeholder data, static detail drawer, React bundle, or the standalone Alpine lifecycle inside Filament. The current native dashboard still lacks searchable/filterable request rows and selected-record details; visual parity remains unverified.

## E. Current route ownership and open acceptance

- `/admin` belongs to the Filament panel; previous route-list evidence recorded `filament.admin.pages.dashboard`.
- `routes/web.php` declares `/dashboard` twice with different controllers and middleware groups (lines 156 and 253). This is an unresolved route/middleware ownership ambiguity; do not infer the effective route from source order alone.
- The preview route is `/dashboard/reference-preview` under `auth`, `can:access-dashboard`, and `admin.security`; no active `/admin/reference-dashboard` route is declared.
- No tests, Artisan commands, database connections, or builds were run in this remediation. PHP syntax checks and `git diff --check` passed.
- Open: resolve the duplicate `/dashboard` declaration; verify effective route middleware in an approved isolated environment; run the new focused tests without production data; review other legacy admin surfaces/storage for remaining secrets; and complete browser/RTL/accessibility acceptance before data binding or re-enabling realtime.
