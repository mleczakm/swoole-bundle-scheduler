# Scheduler examples

Follow the [quick start](../README.md#quick-start) to copy the message, handler,
and schedule into `src/Scheduler/` and start the Swoole server.

## Run a job at a fixed time

For a daily job at 08:45 in Warsaw, install the cron expression parser with
`composer require dragonmantank/cron-expression`. Import `DateTimeZone` and
replace the recurring message in `MainSchedule::getSchedule()` with

```php
RecurringMessage::cron(
    '45 8 * * *',
    new SampleTask('daily at 08:45'),
    new DateTimeZone('Europe/Warsaw'),
)
```

To resume after a restart, call `stateful($cache)` on the schedule, where
`$cache` is an injected cache pool that survives restarts. Add
`processOnlyLastMissedRun(true)` if only the most recent missed occurrence
should run.

## Optional integrations

- [Configuration example](config/swoole_bundle_scheduler.yaml) enables the
  watchdog and heartbeat check. Install and configure
  `macpaw/symfony-health-check-bundle` before enabling the heartbeat check.
- [ConnectionCheckingScheduler](Scheduler/ConnectionCheckingScheduler.php)
  shows how a custom scheduler delegates to the default implementation and
  returns its next due time. For a simple readiness check, configure an
  invokable service with `pre_run`.

See the [configuration and migration guide](../docs/usage.md) for full details.
