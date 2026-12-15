# Changelog

All notable changes to Batoi RAD will be documented here.

## [Unreleased]

## [3.1.0] - 2026-12-15

- Add a database-driven queue scheduler with one CLI cron entry, bounded
  workers, and RAD Admin scheduling, recovery, and heartbeat controls.
  Existing installations start in legacy mode. Follow the [cutover and
  rollback guide](https://github.com/batoisystems/batoi-rad/blob/v3.1.0/rad/docs/operations.md#master-queue-scheduler)
  before enabling the master. Its PHP CLI requires proc_open, PCNTL and POSIX.
- Use one RAD Admin interface with permission-controlled Microservicelet
  management, Monaco editors, and development tools. Keep application records and
  data model management separately accessible.
- Add dashboard alerts, recent activity, and accessible activity charts.
- Improve the Admin header and responsive navigation, and link Help to the
  current RAD documentation.
- Improve notification filters and pagination, add archive restoration, and
  correct audience labels and the unread count.
- Share the Admin navigation catalog and add searchable directory categories,
  task descriptions, and server-side search.
- Update league/commonmark to 2.10.12 to address three dependency advisories.

## [3.0.9] - 2026-12-10

- Improve RAD Admin form labels and validation, scoped API key filtering,
  keyboard navigation, and queue analytics with accessible data tables.
- Correct SSO and authenticator-only MFA setup and sign-in. Add a forward
  migration that widens the configuration value column for structured SSO and
  MFA settings.
- Repair legacy Tenant editing and archiving. Verify workspace role assignment
  and queue execution, version comparison, cancellation, and restoration.
- Pass the local route budgets and the standard and headless package checks.
  See the [RAD Admin review](rad/docs/admin-screen-review.md).

## [3.0.8] - 2026-12-10

- Improve RAD Admin Lite navigation with task shortcuts and a keyboard-accessible,
  permission-filtered page finder.
- Update the shared browser bundle to Batoi UIF 4.2.0. Add expandable records
  tables with keyboard-accessible column resizing and preserve server-side
  paging.
- Fix API key forms, Theme editor initialization, Tenant and Vendor errors, and
  layout overflow on narrow screens. Developer tools stay opt-in.
- Verify the signed 3.0.7 baseline against the updated Admin using desktop and
  mobile browsers. All four release routes stayed within their performance
  budgets. See the [Admin screen review](rad/docs/admin-screen-review.md).

## [3.0.7] - 2026-12-07

- Use Batoi UIF in RAD Admin Lite and Developer. The standard ZIP
  omits Bootstrap, jQuery, and Bootstrap Icons.
- Use SVG icons from UIF, native dialogs, and browser file handling
  in Admin. Keep Monaco scoped to editor screens.
- On the local HTTPS testsite, four routine Admin pages each made
  three fewer resource requests and transferred about 508 KiB less
  per uncached visit. The standard ZIP fell from 7.22 MiB to 4.76 MiB.
  See the [local comparison](rad/docs/performance.md#uif-only-admin-against-v306).

## [3.0.6] - 2026-12-07

- Serve RAD Admin assets directly from a content-versioned directory in the
  standard ZIP. The packaged Apache rules advertise a one-year immutable
  cache lifetime and support conditional and byte-range requests.
- Retain the PHP asset handler for source checkouts and existing Admin asset
  URLs. Verify the versioned directory and its checksums in release CI.
- On the local HTTPS testsite, RAD Admin CSS p95 time to first byte fell
  from 0.607 ms to 0.231 ms compared with v3.0.5.
  See the [Apache setup](rad/docs/installation.md#versioned-admin-assets).

## [3.0.5] - 2026-12-06

- Enforce release performance budgets for the public home page, authenticated
  system API, RAD Admin Lite dashboard, and paginated database list.
- Check browser p50 and p95 latency, PHP p95, SQL queries and duplicate
  queries, peak PHP memory, and same-origin transfer using matched RAD
  access log entries.
- Document the signed v3.0.4 baseline and how to reproduce the benchmark in
  [Performance Budgets](rad/docs/performance.md).

## [3.0.4] - 2026-12-06

- Refresh Developer dashboard summaries in the background. Run
  `php rad/bin/queue.php --refresh-dashboard` once per installation, then
  schedule it every minute as the PHP web-worker account.
- Show the last successful snapshot with an overdue label when its freshness
  threshold passes. The existing `home_dashboard_cache_ttl` setting defaults
  to 120 seconds and has a 30-second minimum.
- In the local HTTPS benchmark with an expired snapshot, query count fell
  from 19 to 7 and p95 fell from 1,559 ms to 173 ms. With a fresh snapshot,
  both builds made 7 queries and the candidate recorded a higher HTTPS p95.

## [3.0.3] - 2026-12-06

- Use explicit columns for frequently used framework queries to avoid schema
  lookups on public routes, Admin requests, and authenticated API requests.
- On the local RAD testsite, the home page went from 2 SQL queries to 1,
  dynamic public routes from 4 to 2, the Admin dashboard from 8 to 6,
  the system API from 4 to 3, and the application API from 8 to 5.

## [3.0.2] - 2026-12-06

- Add opt-in configuration snapshot caching for a single RAD installation.
  Set `deployment.config_cache_ttl` in `rad/config/sys.inc.php` to 1–60
  seconds. The default of 0 keeps caching off.
- Refresh the snapshot after settings change through RAD. Direct MySQL
  edits are picked up at expiry.
- On the local testsite, the home page used one SQL query on a cold request
  and none on five subsequent warm requests with a 30-second TTL.

## [3.0.1] - 2026-12-06

- Speed up API authentication for RAD-generated 256-bit secrets. Existing
  and manually supplied credentials continue to use their password hashes.
- Add `php rad/bin/rotate-api-secret.php <api-key>` to the standard and headless
  distributions. Upgrade all gateway workers before rotating an active
  credential. Rotation takes effect immediately.
- Document the HTTPS benchmark and credential rotation procedure. The
  authenticated one-row lookup measured 2.53 ms p95 with a generated
  credential and 2,969.4 ms p95 on v3.0.0 with bcrypt in the same setup.

## [3.0.0] - 2026-12-06

- Make RAD Admin Lite the default. Enable non-AI development tools with
  `RAD_ADMIN_PROFILE=developer` and application AIF with `RAD_APP_AIF_ENABLED=1`.
- Require explicit JSON response payloads and authorize private file downloads.
  Move queue scheduling to the CLI by default and require authentication for
  the opt-in HTTP runner.
- Scope settings and application data writes. Use a separate read-only MySQL
  account for Developer SQL, and redact credentials from request paths in logs.
- Serve Admin assets before database and session startup. Paginate the
  application table browser and keep log aggregation off the Lite dashboard.
- Support subdirectory installs and publish signed standard ZIPs and release
  indexes alongside the existing signed headless distribution.
- Update `league/commonmark` to 2.10.2 for GHSA-97jj-33gv-5xf9 and
  GHSA-3q6v-r5mr-hxv8.

## [2.0.2] - 2026-09-15

- Fetch the signed tag object explicitly before stable release verification.
- Publish the canonical headless runtime after v2.0.1 publication stopped before
  asset upload; the v2.0.1 tag remains unchanged.

## [2.0.1] - 2026-09-15 (tagged; release assets not published)

- Made headless CI and release validation standalone; private Build integration
  is optional and requires no platform token in RAD releases.

- Updated locked `league/commonmark` to 2.10.1 for GHSA-8rr7-cvq3-gmfh.
- Added the canonical, independently installable headless RAD distribution for
  Batoi Build, with locked runtime dependencies, database baselines, Ed25519
  manifest signatures, checksums, and SBOM companion assets.
- Retained standard RAD Admin packaging; the shared installer also supports
  headless schema files under `rad/install`.
- Fixed Build-generated App rendering for full template filenames and route
  page parts, preserving server-rendered content in the default App JavaScript.
- Added actual Build consumer/tamper tests, installation and HTTP tests, and
  fail-closed stable publication gates. Production signing and publication
  require the authorized trust-key custodian and release maintainer.
- Adopted the maintainer-authorized replacement Ed25519 signing key; Build must
  add its public key before acquiring this release.

## [2.0.0] - 2026-08-11

- Added Composer PSR-4 autoloading for new `Batoi\\Rad\\` classes while
  retaining the legacy RAD autoloader.
- Added aggregate total, unique, and duplicate query profiling without logging
  SQL text or parameters.
- Added `composer ci` as the one-command contributor verification workflow.
- Added shared JSON request/response and CSRF-token boundary utilities, with the
  code-assist and file-manager APIs migrated off duplicated HTTP handling.
- Breaking: DYN is now the only microservicelet type. Static, ID, and UID route
  models, their RAD Admin controls, and their runtime branches were removed.
  Upgrades refuse to narrow the schema while non-DYN records remain.
- Updated `league/commonmark` to 2.9.2 to resolve the August 2026 parser and
  unsafe-link security advisories.

## [1.0.0] - 2026-07-16

- Promoted the validated `1.0.0-rc.1` architecture to general availability.
- Added a machine-checked 1.x compatibility contract.
- Added source formatting and release-boundary complexity checks.
- Made release packaging generate RAD Admin UIF assets from the canonical
  public UIF distribution.
- Added accessibility gates for keyboard navigation, landmarks, accessible
  names, form labels, focus visibility, and alert announcements.
- Added release archive, asset, response-time, query-count, and memory budgets.
- Added request-level performance metrics with one-way session fingerprints;
  raw session identifiers are no longer written to access logs.

## [1.0.0-rc.1] - 2026-07-16

- Added an idempotent CLI installer with administrator provisioning.
- Added database-backed, checksummed migrations and a shared execution lock.
- Added login throttling, CSRF enforcement, MFA hardening, and session rotation.
- Standardized all AI execution on the bundled Batoi AIF distribution.
- Bundled Batoi UIF as the default public client-side distribution.
- Added developer-tool capability flags, safe path handling, and read-only SQL
  enforcement.
- Added readiness diagnostics, release verification, tests, and CI.
- Added deterministic ZIP packaging, a CycloneDX SBOM, checksums, and pinned
  Batoi AIF/UIF integrity verification.
- Added PHP 8.3/8.4, MySQL 8.0/8.4, HTTP authentication, and Chromium RAD Admin
  release gates.
