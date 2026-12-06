# Performance Budgets

The v1 release gates deliberately use broad, reproducible budgets. They catch
large regressions without pretending that localhost timings predict production.

| Boundary | v1 budget |
| --- | ---: |
| Public UIF tree | 4 MiB |
| RAD Admin asset tree | 28 MiB |
| Bundled AIF tree | 3 MiB |
| Release ZIP | 12 MiB |
| Release-boundary PHP peak memory | 32 MiB |
| Local authenticated dashboard navigation | 4 seconds |
| Authenticated dashboard database work | no more than 200 queries |
| Authenticated dashboard duplicate work | no more than 50 repeated query fingerprints |
| Authenticated dashboard PHP peak memory | 64 MiB |
| Dashboard stylesheets and scripts | fewer than 50 |

`PerformanceBudgetTest.php`, `RuntimePerformanceLogTest.php`, the browser smoke
test, and the release verifier enforce these budgets. Access logs record
request-level execution time, total/unique/duplicate query counts, peak memory,
and a one-way session fingerprint; they never record SQL text, parameters, or a
raw session identifier. New work should not increase a route baseline without a
documented reason.

RAD measures dynamic requests from PHP entry through request shutdown. Admin
assets are served before database and session initialization and support
conditional requests. Lite's dashboard avoids workspace and log aggregation
on initial load. Its table catalog and record browser use bounded database
queries with cursor pagination. Use a production-like workload to set p50
and p95 budgets for public pages, API calls, and authenticated Admin routes.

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
