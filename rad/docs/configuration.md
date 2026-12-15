# Configuration

Local bootstrap configuration is stored in `rad/config/sys.inc.php`, which is
created by the installer with mode `0600` and ignored by Git. Environment
variables are appropriate for installation automation; application settings
are subsequently loaded from `s_config`.

Database configuration supports `host`, `port`, `socket`, `ssl_ca`, `name`,
`user`, and `password`. Prefer a dedicated MySQL user restricted to the RAD
database. Use TLS with a trusted CA for remote database connections.

The public base URL must use HTTP or HTTPS and must not contain credentials,
query parameters, or a fragment. Production deployments should use HTTPS and
set secure session cookies. Keep `display_errors` and SQL logging disabled in
production.

## Configuration Snapshot Cache

Set `deployment.config_cache_ttl` in `rad/config/sys.inc.php` to enable the
cache for a single installation. The value is in seconds. Use a value from
1 to 60, or leave it at 0 to read settings from MySQL on every request.

Web requests and RAD CLI workers must use the same installation directory
and be able to write the private `rad/data/config-cache/` directory. Keep
caching disabled when multiple installation directories or servers write
to the same database. RAD invalidates the snapshot when runtime settings
such as application parameters are saved, activated, or archived. Changes
made directly in MySQL become visible when the snapshot expires. If the
cache cannot be read, requests load settings from MySQL. Settings writes
that cannot invalidate a configured snapshot fail before committing.

## RAD Admin

RAD Admin includes settings, application tables and records, identity and
access management, operations, and development tools. The account's privileges
control sidebar links and page access. In **Build & Code**, use **Application
database** to browse table records and **Data Models** to manage schema models.
Credential-shaped parameters are masked in settings and managed through
deployment configuration.

The record browser lists base tables that have the `a_` prefix. Row browsing
requires a single integer primary key named `id`. Row editing is off until
`RAD_ADMIN_EDITABLE_FIELDS` is set to a JSON map of table names to approved
columns such as `{"a_example":["a_label"]}`. Only application columns are
editable. Tables with `space_id` require an explicit workspace filter for edits.
Writes use RAD record versioning.

Accounts with `source_read` and `code_edit` can access Microservicelets, routes,
business classes, templates, and test tools. Existing `RAD_ADMIN_PROFILE`
values are ignored. The system setting `developer_tools_enabled` controls
privileged actions such as saving source files, schema sync, and diagnostic SQL.
The SQL console requires a separate MySQL account configured with
`RAD_DEV_DB_DSN`, `RAD_DEV_DB_USER`, and `RAD_DEV_DB_PASSWORD`. Grant that
account SELECT only on the tables it may inspect. Use `RAD_DEV_DB_SSL_CA` when
the diagnostic account connects to a remote MySQL server.

## Runtime Settings

Server-controlled `RAD_DISPLAY_ERRORS=1` permits error display only when the
database `display_errors` setting also parses as true. Keep this off in
production.

Set up the [master queue scheduler](operations.md#master-queue-scheduler) with
one cron entry per installation. Job schedules, activation and manual run
requests are managed from **Queue → Jobs**. The legacy CLI and optional
token-authenticated POST runner are retained for installations in legacy mode.
To enable legacy HTTP triggering over HTTPS, set `RAD_QUEUE_HTTP_ENABLED=1`
and `RAD_QUEUE_TOKEN`. Send the token through the Authorization Bearer header
and supply the optional form field `job`.

### Developer dashboard summaries

The master also refreshes dashboard snapshots when
`home_dashboard_cache_ttl` is positive. In legacy mode the standalone
`php rad/bin/queue.php --refresh-dashboard` command remains available.
System administrators see log totals, recent activity, queue failures,
and database upgrade status. Accounts with code access see workspace and
access control details.

The dashboard shows when the last snapshot was generated. The existing
`home_dashboard_cache_ttl` system setting controls when it is marked overdue
(default 120 seconds, minimum 30). The last snapshot remains visible during
a missed refresh. The activity and attention panels link to the underlying
Admin pages. The dashboard reads the saved snapshot during web requests.

## Batoi AIF

Set `RAD_APP_AIF_ENABLED=1` to load the bundled AIF library for applications.
Provider setup and execution are independent of the RAD Admin profile. See
[Batoi AIF Integration](aif-integration.md).
