# RAD Admin screen review

Reviewed 10 December 2026 against signed RAD 3.0.7 and an isolated candidate on the local Apache, PHP and MySQL stack. At that release, Lite was the default profile for settings, application data, accounts and operations. The development tools used an opt-in profile. Admin routing keeps AI tools disabled. Applications can opt into Batoi AIF independently.

## Implemented enhancements

- **Dashboard and navigation.** The Lite dashboard links directly to settings, data, users, roles, system health and upgrades using UIF cards. Developer uses the same shortcuts before its first dashboard snapshot. The header has a permission-filtered page finder with a keyboard shortcut, an announced result count and a link to All Modules for use without JavaScript. Sidebar visibility and focusability update together. Home uses existing dashboard data.
- **Database records.** The browser uses UIF 4.2 for expandable, resizable records tables with sticky headers and alternating row shading. Server-side paging and authorization continue to apply. Wider Admin tables get a named keyboard scroll region when they overflow.
- **Page and form defects.** Fixed script initialization on API key forms and Theme details, prevented form scripts from running on generic error pages, added labels to common filters, and gave priority screens a single page heading. The API key UI describes the scopes the server saves. Missing Vendor records return a 404. The legacy Tenant screen links to Workspaces on installations without the legacy table.
- **Responsive behavior.** Improved the Health, Insights and Privileges layouts on narrow screens.
- **Developer source scan.** The scan skips generated Admin bundles and bundled UIF and prunes excluded directories before traversing them.

## UIF adoption and original implementation plan

RAD uses the shared browser build of UIF 4.2.0 and checks its asset hashes during release builds. This phase uses UIF cards, icons, badges, menu styling, design tokens and the table enhancement. The searchable finder uses a native dialog and regular links. The package includes the official root artifacts used by RAD and applications. [UIF 4.2.0 release](https://github.com/batoisystems/batoi-uif/releases/tag/v4.2.0) · [UIF component registry](https://github.com/batoisystems/batoi-uif/blob/v4.2.0/docs/data-uif-registry.md)

1. **Make forms and lists consistent.** Associate remaining controls with visible labels, add descriptive errors and status updates, and standardize filters, empty states and pagination. Use UIF form components to enhance server-rendered fields. Apply scoped UIF filtering to lists whose full data is already in the browser. Verify the common tasks by keyboard and screen reader.
2. **Exercise record and integration workflows.** Seed representative SSO and MFA settings, workspace roles, queued jobs and Developer objects. Verify validation, permissions, cancellation and restoration on disposable copies. Review overlapping legacy help views and Tenant actions against upgraded installations.
3. **Extend UIF where workflows benefit.** Evaluate status badges for release, queue and log states, tabs for related views on the same page, and charts with a text summary and underlying data. Keep editors route-specific. Check responsive contrast and forced colors, and keep the public and Admin route budgets as release gates.

## Local verification

| Browser audit | Signed 3.0.7 | Candidate |
| --- | --- | --- |
| Lite desktop requests with HTTP 200 | 80 of 87 | 80 of 87 |
| Developer desktop requests with HTTP 200 | 165 of 210 | 167 of 211 |
| Developer HTTP 500 responses | 3 | 0 |
| Desktop routes with uncaught JavaScript errors | 9 | 0 |
| Desktop routes with multiple main headings | 17 | 0 |
| Mobile routes with document-wide horizontal overflow | 5 of 90 | 0 of 95 |
| Desktop routes with detected unlabeled controls | 104 | 73 |

The remaining non-200 results were 403, 404 or 405 responses. The Developer probe found one more route through a Theme editor link. Targeted Chromium and WebKit checks passed for the finder, API key form, records table expansion and keyboard resizing, server paging, mobile reflow and Developer profile boundaries. Routine Lite pages made zero Monaco requests. Chromium verified that the Developer theme editors still load Monaco.

Composer CI, the standard archive check and the Playwright suite passed. The signed-in dashboard on the canonical testsite returned HTTP 200 after the local MySQL service was restored.

### Release route budgets

Both builds passed all four [release budgets](performance.md) on local Apache HTTPS. Playwright ran three warm-ups and 20 requests per route per build, with the browser cache disabled and external assets blocked.

| Route | Browser median, ms | Browser p95, ms | Median transfer, bytes | Maximum queries in each build |
| --- | --- | --- | --- | --- |
| Public home | 38.4 → 38.9 | 44.1 → 43.0 | 695,620 → 749,116 | 1 |
| API authentication | 11.5 → 11.4 | 14.1 → 12.7 | 416 → 416 | 4 |
| Lite dashboard | 50.4 → 53.8 | 265.3 → 56.9 | 650,500 → 728,085 | 7 |
| Database records | 88.8 → 60.0 | 187.3 → 80.9 | 653,492 → 730,375 | 9 |

UIF 4.2.0 adds 53,496 bytes to the cold public home response. The candidate remained 37,316 bytes below the 768 KiB public transfer budget. Local latency varied across runs, so the comparison is a release-budget check.

The initial review covered 199 screen templates. The current inventory includes the shared Tenant edit view. Automated browser scans exercised safe GET routes and available record links on synthetic data at desktop and 390 px mobile widths. Counts include route aliases. External identity providers, mail/SMS delivery, deployment actions and workflows requiring records absent from the fixture need separate functional checks. Source review covers those templates. Browser checks inspect visible labels, headings, runtime errors and overflow. Screen-reader semantics and visual contrast need manual coverage.

### Implementation follow-up against signed RAD 3.0.8

The candidate was installed in disposable Lite and Developer copies of the local Apache testsite. The canonical signed installation and its database were kept separate.

| Workstream | Delivered and verified |
| --- | --- |
| Forms and lists | Connected visible field labels to their controls, added native invalid-field focus and a UIF error summary, and scoped API key filtering with announced counts and an empty state. Kept application data and queue history pagination server-side. |
| SSO and MFA | Fixed structured configuration persistence with a forward migration. Verified SSO client registration and disable, an exact local callback, a PKCE exchange, signature verification against the server JWKS, full sign-in from a separate local RAD client, MFA policy saving, and fresh sign-in using an enrolled authenticator. |
| Workspaces and Developer | Verified assigning a workspace role and the Lite editor boundary. Created, ran, compared, and restored a disposable queue job, including cancelling restoration. Exercised the legacy Tenant form and its record actions on an upgraded fixture. Both Developer guide data-type URLs now use the same template. |
| UIF and accessibility | Added keyboard-operated queue history tabs, chart data tables, and readable status badges. Checked selected panel state, focus, names, and contrast in normal and forced-colors browser sessions. WebKit exposed the sign-in labels, error summary, tab panel, and chart data table in its accessibility tree. Monaco remains limited to editor views. |

The migration widens the configuration value column so SSO client registrations and MFA policy can be saved on existing installations. Fresh packages use the same schema. The migration was applied to the disposable v3.0.8 database and verified before running the workflows.

The seeded route scan covered 316 desktop and 95 mobile requests. It detected no unlabeled visible inputs, uncaught JavaScript errors, HTTP 500s, or document-wide horizontal overflow. Eleven representative screens passed the selected axe checks in both normal and forced colors. The standard and test-signed headless packages passed archive verification. The headless fixture installed twice, passed its readiness checks, and served its public routes.

The standard browser suite and all four release route budgets passed on the local fixture.

| Route | Browser p95 | PHP p95 |
| --- | --- | --- |
| Public home | 52.2 ms | 16 ms |
| API authentication | 24.6 ms | 19 ms |
| Lite dashboard | 76.7 ms | 28 ms |
| Database records | 193.9 ms | 79 ms |

VoiceOver started, but its local automation interface timed out before spoken output could be verified. The browser checks covered keyboard focus and the accessibility tree. Manual VoiceOver confirmation of speech and announcement timing remains open. SSO used RAD's local OIDC server and a disposable client. No external identity or notification account was used.

### Dashboard follow-up against signed RAD 3.0.9

Lite showed shortcuts only. Developer labelled the most recent recorded day as “Today” and listed upgrade files without checking the migration ledger. Both needed a summary that puts current operational signals before navigation.

1. Put items needing attention first. Show snapshot freshness, logged errors, the latest failure status of active queue jobs, and migration status. Link to the corresponding Admin page for each item.
2. Show six recent items with their category and timestamp. Use audit events and error logs, and fill remaining spots with request activity when available. Keep messages and payloads on the corresponding detail pages.
3. Show request, error, and SQL totals for the latest recorded date. Use UIF bar charts for up to seven recorded days, with a keyboard-accessible daily totals table. Keep existing shortcuts and Developer workspace and access control details.

System-wide activity is available to the system administrator in either profile. The web request reads the snapshot from disk. The [background refresh](configuration.md#developer-dashboard-summaries) builds the snapshot and reads the migration ledger, queue, and logs.

Chromium verified both Admin profiles, a restricted access administrator, action links, missing and stale snapshots, healthy and actionable states, snapshot redaction, and reflow at 390 px. The dashboard passed the selected axe checks in regular and forced colors. In WebKit the daily totals table remained usable with JavaScript disabled.

All four release routes met their budgets in 20 measured requests per route per build on local Apache HTTPS. Dashboard browser p95 was 74.7 ms on v3.0.9 and 60.5 ms with the changes. PHP p95 was 13 ms and 12 ms, respectively. The dashboard remained at seven database queries, and median transfer increased from 733,248 to 742,351 bytes.

### Unified RAD Admin

RAD Admin now exposes its operational pages and development tools through the
same permission-filtered sidebar and page finder. The **Application database**
link opens the paginated records catalog. **Data Models** retains model and
schema management. Monaco loads when a code editor opens. Privileged source
writes and diagnostic tools still require their existing capability and setting.

### Notifications follow-up

The old Notifications table needed horizontal scrolling at 390 px. It could display a direct notification as global and read severity from the wrong level of its stored metadata. Its bulk-read control sent a value the endpoint did not support, and archived unread rows could still count in the header.

1. Use a responsive list with visible scope, severity, and unread labels. Put commonly used filters first and keep workspace, event type, and page size in an expandable section.
2. Keep list filters and pagination when users mark notifications read, archive them, or restore them. Use form submissions and the standard Admin status message so the actions also work with JavaScript disabled.
3. Derive audience from the recipient and workspace, and keep direct notifications out of other accounts' inboxes. Shared notifications retain administrator-managed read and archive state. Exclude archived rows from the header's unread count.

### Admin directory follow-up

The directory's 50 links opened on the local fixture. The page used a separate menu list from the sidebar, showed internal paths as descriptions, and depended on JavaScript for search.

1. Use one permission-filtered catalog for the directory, sidebar, account menu, and keyboard finder. Include queue views, system inventory, and personal settings in the directory.
2. Organize destinations by the same categories as the sidebar. Add category links and identify each page by its task or purpose.
3. Search by page name or task. Keep fast filtering and provide a bookmarkable server search for use without JavaScript. Keep the authorization rules on the target pages.

## Complete screen inventory

The middle columns list the exact template suffixes in `rad/admin/ui`. For example, Home’s `view` is `home-view.html.php` and renders at `/rad-admin/home/view`. A plus sign marks composed, special-response or alternate templates whose filenames do not map directly to a controller method. Record actions can require an ID or other parameters. Availability depends on the Admin route policy and account permissions.

| Area | Lite templates | Developer and disabled templates | Review and recommended next improvement |
| --- | --- | --- | --- |
| `accesslog` | `view` | – | Name filters and page-size controls. Next, distinguish expanded request details and announce export or purge outcomes. |
| `activity` | `view` | – | Clarify time filters and when the most recent event was recorded. |
| `adminlogin` | `view` | – | Keep explicit labels and password-manager support. Verify recovery and MFA transitions with a screen reader. |
| `aiassist` | – | `view` (disabled) | Keep route-policy coverage for this disabled screen. |
| `aiconfig` | – | `view` (disabled) | Keep route-policy coverage for this disabled screen. |
| `all` | `view` | – | Search and group available modules. Keep the directory usable without scripts. |
| `api` | `add`, `edit`, `view` | – | Initialize System API options reliably and describe saved scopes. Next, test rotation and retry states end to end. |
| `apiendpoint` | – | `docs`, `endpoints`, `services`, `verify`, `view` | Separate reference, endpoint and verification tasks with clear navigation and examples. |
| `appdata` | `browse`, `view` | `add`, `executesql`, `inventory` +, `sync` | Expand and resize records tables in UIF. Add explicit editing, inventory and sync feedback. |
| `codex` | – | `view` (disabled) | Keep route-policy coverage for this disabled screen. |
| `config` | `add`, `edit`, `mfa`, `systemtables`, `view` | – | Name table filters. Clarify the source and effective value of sensitive parameters. |
| `content` | – | `add`, `edit`, `view` | Standardize labels and feedback between content lists and forms. |
| `controller` | – | `add`, `addchema` +, `code`, `detail`, `diffversion`, `edit`, `view`, `viewall`, `viewone` +, `viewrecords`, `viewschema` | Reflow wide schema grids and clarify navigation between records, code and revisions. |
| `dataexplorer` | – | `view` | Make selection, active scope and empty results explicit before opening data. |
| `devguide` | – | `access_diagrams`, `appclass`, `appclasses`, `branching`, `cache`, `data-types`, `datatypes`, `dbview`, `diagrams`, `ip_access_control`, `navmap`, `request_flow`, `rundatadoc`, `tools`, `view` | Consolidate paired legacy explanations and use descriptive headings and table captions. |
| `devsecops` | – | `view` | Show status, prerequisites and output for available operations. |
| `dotphrase` | – | `add`, `edit`, `view` | Improve heading order. Add terminology guidance and search feedback. |
| `errorlog` | `view` | – | Name filters and page-size controls. Verify keyboard access to details and purge confirmation. |
| `errorpage` | – | `ip-restricted` + | Check the restricted error response with long request paths and keyboard access. |
| `governance` | `changelog`, `health` | `cache`, `forgotpasswordlog`, `insights`, `strayroutes`, `workspace_audit` | Improve mobile Health and Insights. Extend labels and status to audit and history tools. |
| `home` | `view` | – | Surface routine tasks as cards. Keep scheduled metrics and their timestamps clear in Developer. |
| `iam` | `privilegematrix` | – | Keep dense matrices scrollable and identify permissions by role and action. |
| `ipaccess` | `view` | – | Clarify scope, entry type and effective restrictions before save. |
| `membership` | `view` | – | Make search scope and the affected membership explicit. |
| `mfa` | `channels`, `dashboard`, `policy`, `providers`, `security`, `ux` | – | Link policy, delivery channels and controls. Validate errors on seeded provider workflows. |
| `microservice` | – | `add`, `aiwizard` (disabled), `detail`, `edit`, `import`, `ipaccess`, `sniff`, `view` | Clarify upload and validation feedback. Group runtime details, access and editing by task. |
| `nav` | – | `view` | Support keyboard selection and reordering with explicit move controls. |
| `notifications` | `settings`, `view` | – | Announce filter and read-state changes. Keep preferences reachable from the same flow. |
| `observability` | – | `findcode` | Make scope and navigation clear when moving from a result to source. |
| `permissionbindings` | `view` | – | Identify the principal, scope and resulting grant before save. |
| `privilege` | `view` | – | Keep matrices keyboard-scrollable and identify each control by its row. |
| `profile` | `changepwd`, `mfa`, `notifications`, `overview`, `preferences`, `sessions` | – | Standardize field guidance and confirm changes to sign-in methods and sessions. |
| `queue` | `cron`, `history`, `jobs`, `overview`, `view`, `viewone` | `add`, `diffversion`, `edit`, `job-diffversion` +, `job-edit` + | Distinguish job state, history and timestamps. Verify scheduler and edit flows on fixtures. |
| `role` | `add`, `edit`, `view`, `viewone` | `sniff` | Label filters. Verify row action names and clarify the effect of scope changes. |
| `route` | – | `add`, `addmultiple`, `code`, `detail`, `diffversion`, `edit`, `help`, `helpedit`, `view`, `viewall` | Give records, help, code and revisions a consistent path back to the list. |
| `sca` | – | `view` | Show result sources and progress for long operations. |
| `space` | `add`, `adduser`, `edit`, `ipaccess`, `setowner`, `view`, `viewone` | `sniff` | Keep workspace scope explicit across ownership, membership and IP workflows. |
| `sqllog` | – | `view` | Make long statements readable with wrapping and copy controls. |
| `sso` | `add`, `configassistant`, `edit`, `issue`, `manage`, `setup`, `test`, `view`, `wizard` | `form` + | Clarify setup stages and test outcomes. Verify with a disposable identity provider. |
| `ssoclient` | `add`, `edit`, `view` | – | Show validation and focused confirmation for client and redirect changes. |
| `techdocs` | `view` | `accesscontrol`, `aclreport`, `dotphrases` | Improve in-page navigation and captions for generated documentation. |
| `telemetry` | – | `list`, `view` | Explain time range and units. Pair charts with readable values. |
| `tenant` | – | `add`, `edit`, `view` | Link to Workspaces on fresh installs. Preserve legacy definitions and verify tenant-only actions on upgraded installations. |
| `testplan` | – | `add`, `report`, `view`, `viewone` | Clarify the relation between a plan, its runs and its report. |
| `testrun` | – | `viewone` | Show status, timing and connection to the originating plan. |
| `theme` | – | `add`, `diffversion`, `duplicate`, `edittemplate`, `view`, `viewone` | Fix detail initialization. Keep the editor route-specific and improve version navigation. |
| `uiassets` | – | `editfile`, `trash`, `view` | Label search. Verify keyboard access to file actions, trash and editing. |
| `uitpl` | – | `add`, `diffversion`, `edit`, `view`, `viewone` | Keep editor focus separate from page shortcuts and improve revision context. |
| `upgrade` | `view` | `add`, `edit` | Show current and available versions and make eligibility easy to read. |
| `user` | `add`, `addRole`, `edit`, `managePlatformRole`, `manageWorkspaceRole`, `resetPassword`, `view`, `viewone` | `backfillportalrole`, `diagnostics`, `editRoles` + | Label identity filters and verify feedback and scope for role and recovery tasks. |
| `vendor` | – | `add`, `detail`, `edit`, `filesystem`, `view` | Return a clear 404 for missing records and label list search. |
| `version` | – | `view` | Clarify the release, source revision and dependencies shown. |
| `wf` | – | `inventory` | Make workflow transitions and current status easier to scan. |
| `wfaction` | – | `add` | Validate the target state and label action fields consistently. |
| `wfstate` | – | `add` | Label transitions and explain the effect of setting initial or final state. |
| `xmlreader` | – | `view` | Locate parsing failures and keep the data view keyboard-scrollable. |
