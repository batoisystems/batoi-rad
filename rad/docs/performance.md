# Performance Budgets

The release checks cap shipped asset sizes, browser work, and dynamic request
cost. The Chromium smoke test also checks that authenticated dashboard
navigation completes within 4 seconds and uses fewer than 50 scripts and
stylesheets.

| Package boundary | Budget |
| --- | ---: |
| Public UIF tree | 4 MiB |
| RAD Admin asset tree | 28 MiB |
| Bundled AIF tree | 3 MiB |
| Release ZIP | 12 MiB |
| Release-boundary PHP peak memory | 32 MiB |

## UIF-only Admin against v3.0.6

The standard ZIP omits Bootstrap, jQuery, and Bootstrap Icons. The measured
archive was 4.76 MiB, compared with 7.22 MiB for signed v3.0.6. Chromium ran
15 interleaved uncached visits per build and page on the same local Apache
HTTPS testsite. The request count excludes HTML. Transfer includes HTML
and same-origin resources.

| Admin page | Resource requests, v3.0.6 → UIF | Median transfer, v3.0.6 → UIF |
| --- | ---: | ---: |
| Dashboard | 8 → 5 | 1,144.6 → 635.7 KiB |
| Settings | 9 → 6 | 1,176.4 → 668.2 KiB |
| Users | 8 → 5 | 1,146.0 → 637.2 KiB |
| Database list | 8 → 5 | 1,147.5 → 638.6 KiB |

The local checks exercised navigation, dialogs, asset sorting and upload,
XML formatting, and the Developer Monaco editor. The routine pages
continued to make zero Monaco requests.

## Admin asset cleanup against v3.0.6

Compared the signed v3.0.6 release and the cleanup build on the same local
Apache HTTPS testsite. Chromium made 15 interleaved visits per page and build
against the same synthetic database, with browser caching disabled and
third-party requests blocked. Counts are same-origin resources at the load
event. Transfer is the median for those resources and the HTML document.

| Admin page | Resource requests, v3.0.6 → cleanup | Transfer, v3.0.6 → cleanup |
| --- | ---: | ---: |
| Sign-in | 5 → 5 | 820.3 → 820.3 KiB |
| Dashboard | 8 → 7 | 1,144.6 → 1,056.5 KiB |
| Settings | 9 → 8 | 1,176.4 → 1,088.3 KiB |
| Users | 8 → 7 | 1,146.0 → 1,058.0 KiB |
| Database list | 8 → 7 | 1,147.5 → 1,059.5 KiB |
| Error Log | 8 → 8 | Varies with log size |

All six pages made zero Monaco requests on both builds. The Developer theme
editor loaded and displayed Monaco. Error Log, UI Assets, and XML Reader still
loaded jQuery. Error Log reported the same existing `setActiveTab` error on
both builds. The Bootstrap JavaScript fallback loaded with UIF disabled.

The standard ZIP omits six duplicate UIF files and is about 480 KiB smaller. Admin
uses the shared UIF assets, and the legacy Admin UIF URLs still serve those
files. Those measurements describe the earlier asset-deduplication build.

## Admin asset delivery against v3.0.5

Compared the signed v3.0.5 package with the versioned-asset candidate on the
same Apache 2.4.66 HTTPS testsite. The baseline served assets through PHP
8.5.2. Each asset had 30 interleaved requests per build after five warm-ups.
Time to first byte excludes connection setup. The returned bytes matched
for both builds.

| Asset | v3.0.5 p50 / p95 | Versioned static p50 / p95 |
| --- | ---: | ---: |
| RAD Admin CSS | 0.500 / 0.607 ms | 0.192 / 0.231 ms |
| Bootstrap CSS | 0.530 / 0.676 ms | 0.204 / 0.245 ms |
| Bootstrap JS | 0.504 / 1.267 ms | 0.202 / 0.245 ms |
| Bootstrap Icons WOFF2 | 0.512 / 0.765 ms | 0.208 / 0.221 ms |

Apache returned byte ranges directly for versioned files and advertised
`max-age=31536000, immutable`. The legacy URL advertised a one-hour lifetime.
HEAD and conditional GET worked on both paths. See
[installation guidance](installation.md#versioned-admin-assets).

## v3.0.4 four-route baseline

Measured the signed v3.0.4 package over HTTPS on the local RAD testsite,
using Apache 2.4.66, PHP 8.4.17, MySQL 8.0.44, and the locked Chromium build.
Three runs each used 20 samples per route after three warm-ups. The isolated
fixture used RAD Admin Lite and 1,000 synthetic application records. The API
used a RAD-generated credential to read one row, and the database list showed
the first 25 rows with a next-page cursor. The configuration cache was off.

Navigation latency runs through the browser load event. API latency includes
reading and decoding the JSON response. Browser caching was disabled and
external resources were blocked. Transfer sums the document and same-origin
resources started by the load event, or the API response alone. PHP time,
SQL counts, and memory came from the matching access log entry for each sample.

| Route | Browser p50 | Browser p95 | PHP p95 | Max SQL queries | Peak PHP memory | Same-origin transfer |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Public home `GET /` | 21.9–22.6 ms | 24.2–28.7 ms | 4–5 ms | 1 | 2 MiB | 679.3 KiB |
| System API `POST /api` | 10.1–13.3 ms | 12.3–15.8 ms | 7–9 ms | 4 | 2 MiB | 416 B |
| Lite dashboard `GET /rad-admin/home/view` | 41.7–43.4 ms | 46.0–49.7 ms | 8–10 ms | 7 | 2 MiB | 1,143.0 KiB |
| Database list `GET /rad-admin/appdata/browse/a_benchmark_records` | 47.1–48.8 ms | 49.5–53.4 ms | 14–17 ms | 9 | 2 MiB | 1,146.0 KiB |

The CI-style loopback PHP server produced the same query counts and similar
transfer sizes. Its highest browser p95 across two checks was 102.1 ms on the
dashboard, and peak PHP memory reached 4 MiB on the Admin pages.

## Route release budgets

The PHP 8.4 and MySQL 8.4 Chromium CI job checks these limits on pull requests
and during stable releases. Browser and PHP time limits allow for shared-runner
variation. SQL limits allow one extra query above the v3.0.4 fixture, with
at most two duplicate queries per request. Every sample must have a matching
RAD access log record.

| Route | Browser p50 / p95 | PHP p95 | Max SQL queries | Peak PHP memory | Max same-origin transfer |
| --- | ---: | ---: | ---: | ---: | ---: |
| Public home | 150 / 350 ms | 75 ms | 2 | 6 MiB | 768 KiB |
| System API | 50 / 125 ms | 50 ms | 5 | 4 MiB | 2 KiB |
| Lite dashboard | 175 / 400 ms | 100 ms | 8 | 8 MiB | 1,280 KiB |
| Database list | 200 / 450 ms | 125 ms | 10 | 8 MiB | 1,280 KiB |

To reproduce the benchmark locally, use a fresh RAD install with a disposable
local database named `rad_route_perf_<12 lowercase hexadecimal characters>`.
Use the Lite profile and the default configuration cache setting of zero. Set `RAD_TEST_BASE_URL` to that install, use its administrator credentials in
`RAD_TEST_ADMIN_USERNAME` and `RAD_TEST_ADMIN_PASSWORD`, and run from this
checkout with Chromium installed.

```sh
umask 077
rad_perf_dir=$(mktemp -d)
export RAD_TEST_PERFORMANCE_FIXTURE="$rad_perf_dir/api.json"
export RAD_TEST_PERFORMANCE_REPORT="$rad_perf_dir/browser.json"
php rad/tests/RoutePerformanceFixture.php /path/to/test-install/rad > "$RAD_TEST_PERFORMANCE_FIXTURE"
npm test --prefix rad/tests/browser -- route-performance.spec.mjs
php rad/tests/RuntimePerformanceLogTest.php /path/to/test-install/rad/log "$RAD_TEST_PERFORMANCE_REPORT"
```

Use `--measure` on the last command when collecting a baseline. Running
without that flag enforces the limits and reports each violation.

## API authentication profile

The earlier v3.0.0 run with the PHP development server measured 1,916 ms
p50 and 3,106 ms p95 for an authenticated one-row lookup. The table below
reruns that workload over HTTPS on Apache 2.4.66 with four persistent PHP
8.4.17 FastCGI workers per build, OPcache enabled, and a shared MySQL 8.0.44
fixture of 1,000 synthetic rows. Each result uses 20 serial requests after
three warm-up requests over a reused TLS connection.

| Build and credential | HTTP p50 | HTTP p95 | Account lookup p50 | Secret verification p50 |
| --- | ---: | ---: | ---: | ---: |
| Released v3.0.0, bcrypt | 1,293.2 ms | 2,969.4 ms | 1.04 ms | 1,288.09 ms |
| Candidate, existing bcrypt | 1,079.9 ms | 1,150.8 ms | 0.76 ms | 1,075.96 ms |
| Candidate, generated credential | 2.30 ms | 2.53 ms | 0.58 ms | 0.012 ms |

The lookup and authorization run for every request. The candidate retains
the v3.0.0 bcrypt verifier for existing secrets, and the two bcrypt runs
show timing variation on the local host. The generated-credential run uses
the same API account, permissions, and response after
[rotating its secret](operations.md#api-credential-rotation). The comparison
uses synthetic data to isolate authentication cost. Deployments should
measure their own endpoints and traffic before setting latency budgets.

## Developer dashboard refresh profile

Measured v3.0.3 and the background-refresh candidate over HTTPS on the same
local Apache, PHP 8.4, and MySQL testsite. The fixture used one workspace and
200,000 synthetic access-log entries across four days. Each row summarizes 20
authenticated requests per build, interleaved with the other build. The
configuration cache was off in both builds to isolate dashboard aggregation.

| Dashboard snapshot | Build | SQL queries | PHP p50 | PHP p95 | HTTPS p50 | HTTPS p95 | Peak PHP memory |
| --- | --- | ---: | ---: | ---: | ---: | ---: | ---: |
| Expired | v3.0.3 | 19 | 648.5 ms | 1,500 ms | 744.15 ms | 1,558.77 ms | 2 MiB |
| Overdue | Background refresh | 7 | 20 ms | 58 ms | 87.11 ms | 173.18 ms | 2 MiB |
| Fresh | v3.0.3 | 7 | 16.5 ms | 37 ms | 63.03 ms | 284.17 ms | 2 MiB |
| Fresh | Background refresh | 7 | 14.5 ms | 36 ms | 50.45 ms | 541.24 ms | 2 MiB |

v3.0.3 rebuilt expired snapshots during the request. The candidate displayed
the last summary with an overdue label and rebuilt it through the
[scheduled CLI command](configuration.md#developer-dashboard-summaries).
One CLI refresh took 1.10 seconds. With fresh snapshots, PHP timings and query
counts were similar, and HTTPS p95 was higher for the candidate in this run.
