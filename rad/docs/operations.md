# Security and Operations

## Deployment

- Serve only `public_html/`; deny direct web access to `rad/`.
- Use HTTPS, secure/HTTP-only cookies, trusted proxy configuration, and a
  restrictive firewall.
- Give the web process write access only to required runtime directories.
- Limit RAD Admin source and code privileges to trusted accounts. Set
  `developer_tools_enabled` where privileged source actions are needed and enable
  Batoi AIF only for applications that use it.
- Run `composer audit`, `composer test`, `composer analyse`, and
  `php rad/bin/doctor.php` before promotion.

## Backup and Restore

Back up the MySQL database and `rad/config`, `rad/data`, `rad/ms`, and any
application-owned public uploads together. Encrypt backups and test restores.
Before an upgrade, take a consistent database snapshot and retain the prior
release archive. To roll back application code, restore that archive; if an
applied migration is not safely reversible, restore the matching database
snapshot as well.

## API credential rotation

Upgrade every gateway worker before rotating an API secret. The rotation
command accepts the identity of an existing active API account and writes a
JSON object containing `api_key` and `security_key` to standard output. Save
the output to your secret manager or a new private file. Keep the file out of
the web root, logs, and source control.

```sh
(umask 077; set -C; php rad/bin/rotate-api-secret.php api_example > new-api-credential.json)
```

Rotation takes effect immediately without changing the account's permissions.
Update the client with the new security key. For a cutover with overlapping
credentials, provision a second API account with the required permissions,
rotate that account, switch clients, and revoke the original account.

RAD generates each rotated secret from 32 cryptographically random bytes.
It stores only a versioned SHA-256 digest and compares digests in constant
time. Legacy and manually supplied secrets continue to use their original
password hashing path. Account status, IP restrictions, API type and endpoint
permissions are checked from the current account on every request.

## Master queue scheduler

RAD uses one private PHP CLI entry point at `rad/bin/queue_jobs_master.php`.
Run it every minute as the installation's service account. Its PHP CLI must
provide `proc_open`, PCNTL and POSIX functions. Use the same deployment
environment and runtime directory permissions as the rest of the installation.
Share the private queue logs with any other nodes serving the Admin history.
Set `RAD_QUEUE_PHP_BINARY` or `deployment.queue_php_binary` to an absolute CLI
path when the Admin server cannot discover it. The scheduler and job scripts
belong outside `public_html`.

### Upgrade and cutover

1. Back up the database, private job directory and all original cron entries.
   Inventory named and unnamed `queue.php` invocations, token-authenticated
   HTTP triggers, any direct custom-script invocations, and the standalone
   dashboard refresh. Record any per-job timing and execution policies set in
   those triggers.
2. Upgrade every process that can run the existing queue. In **Queue → Jobs**
   compare active registrations and scheduled times with the inventory. Existing
   intervals and stored due times carry over. Translate timings that exist only
   in external triggers to Admin schedules before removing those triggers. A
   registration without an interval or a stored due time needs an explicit
   schedule if it is meant to run automatically. Resolve duplicate active or
   inactive registrations and missing scripts before enabling their jobs.
3. Suspend every old queue and dashboard trigger on all hosts. Wait for runs
   already in progress to exit, including direct custom-script invocations.
   Run the verified PHP and master script from **Queue → Cron Setup** with
   `--dry-run`. Confirm the installation, mode, due registrations and reported
   issues. A dry run does not create registrations, update the heartbeat,
   acquire claims, write a configuration cache or run a worker. On a fresh
   install an empty queue preview is expected.
4. Run the same PHP and master script with `--activate`. This registers any
   missing RAD built-ins and hands ownership to the master under the queue's
   database lock. Install the single line shown in **Cron Setup**. The
   upgraded legacy CLI, HTTP runner and standalone dashboard command skip
   execution while the master owns the queue. Only use the operational flags
   interactively. The cron line invokes the script with no arguments.
5. Within a few minutes, verify the heartbeat and review **Queue → History**.
   Confirm any installation-specific job, and verify the dashboard snapshot if
   enabled. Cron Setup verifies the absolute executable and script paths.
   Test them under the cron identity as filesystem permissions and environment
   may differ from the Admin process.

### Rollback

Disable the master cron entry first and let the current tick finish. Run the
same PHP and master script with `--deactivate`. If it reports a busy scheduler
or worker, let it finish and retry. Then restore the saved legacy triggers. Keep
the upgraded framework in place for this rollback so the previous runner uses
the same queue state and lock. It can process the new schedules when invoked
without a name. For old per-job cron entries, restore their original timing
and only restore external triggers for jobs you intend to run. A rollback
to an older RAD binary needs the matching backup if you also need the original
schedule definitions and cursors. Verify execution history before re-running
work when restoring an earlier database snapshot.

### Scheduling and recovery

- Intervals retain the legacy durations. Calendar schedules are daily or
  weekly at an installation-local time. During a clock change, PHP moves a
  nonexistent time forward by the transition and selects one occurrence of
  an ambiguous time. One-time jobs consume their due slot once. Manual jobs
  run after an authorized operator requests execution.
- A stored recurring slot advances to the first future time on its original
  cadence. After downtime RAD runs one missed slot and skips the backlog.
  Manual runs outside a due slot leave the next scheduled run in place. A
  manual request and a due schedule for the same job can share one run.
  Pausing keeps the scheduled cursor and clears pending manual requests or
  retries. Resuming can run one overdue occurrence.
- A database lock serializes ticks and a durable per-job claim consumes the
  scheduled slot before the callback starts. A private subprocess isolates job
  failures. A tick starts at most 20 attempts within a 50-second execution
  budget, with 1–45 seconds per attempt. Job-specific timeouts default to 20
  seconds. Use cooperative checkpoints for long jobs and keep work in the
  monitored process. Installations that retain legacy mode can still use the
  earlier in-process runner on hosts without a compatible CLI.
- When an interrupted attempt's worker lock clears, the next tick records a
  failed interruption. Automatic retries default to zero. Enable up to three
  retries only for jobs known to tolerate re-execution after an unknown
  outcome. Retry delays begin at 60 seconds and double per attempt. Custom PHP
  callbacks retain the existing context keys and receive `scheduled_at` and
  a stable `execution_key` for use in application-level deduplication. A
  callback and its external side effects cannot be committed atomically by
  the framework. Independently launched child processes need their own
  limits and cleanup.
- The queue overview flags an active due job after two minutes and a missing
  master heartbeat after three minutes. The Jobs screen exposes registration
  problems, pending requests and retries. Queue History uses the existing
  private queue log and shows trigger, slot and attempt for new runs.
- Existing `s_queue` columns keep registrations, statuses and due cursors.
  Internal `rad_queue_master` and `rad_queue_job_<id>` entries in `s_config`
  hold scheduler state and policy outside the application setting values.
  Both tables retain their original schemas. Keep these records with the
  database backup. Keep custom PHP jobs under `rad/data/queue/jobs`; the
  standard RAD archive ships the scheduler and Admin code while leaving the
  installation job directory, configuration and logs out of the ZIP.

## Logging and Incident Response

Application and security logs belong under `rad/log`, outside public routing.
Rotate and retain them according to local policy, restrict access, and avoid
logging credentials, session values, full prompts, or sensitive source. Revoke
active sessions and rotate affected database/provider credentials after a
suspected compromise.

## Troubleshooting

Run `php rad/bin/doctor.php` first. A failed database check commonly indicates
an incorrect host/socket/TLS CA, unavailable MySQL service, or insufficient
privileges. A migration checksum failure means an applied migration was edited;
restore the original file and add a new migration. UIF failures should be
checked with `php rad/bin/verify-release.php`. Do not solve permission failures
with world-writable directories.
