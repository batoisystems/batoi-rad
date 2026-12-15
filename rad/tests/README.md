# RAD Tests

Framework tests belong in this directory. Runtime data and tests copied from a
live installation must be reviewed and sanitized before they are committed.

## Queue scheduler

`composer test` covers interval cadence, calendar timing across daylight saving
changes, one-time schedules, and schedule validation. For the database and CLI
checks, install RAD against a new local database named `rad_queue_test_` followed
by 12 lowercase hexadecimal characters. Leave its queue empty and pass its
private `rad` directory to the integration test.

```sh
php rad/tests/QueueSchedulerIntegrationTest.php /absolute/path/to/disposable-install/rad
```

The integration test creates fixture jobs and scheduler state in that database
and private job directory. It checks unchanged schema definitions, preview,
cutover, disabled jobs, calendar and manual execution, competing processes,
timeouts, recovery, retries, and rollback. Use a new fixture for each run.
