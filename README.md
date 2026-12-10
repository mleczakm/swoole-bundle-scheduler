# Swoole Bundle Scheduler

Run [Symfony Scheduler](https://symfony.com/doc/current/scheduler.html) inside
[swoole-bundle](https://github.com/symfony-swoole/swoole-bundle). Start the Swoole
HTTP server and it will dispatch scheduled messages through Symfony Messenger.
You can use it for periodic work such as refreshing a cache or sending reminders
without running a separate `messenger:consume scheduler_*` process.

Requires PHP 8.3 or newer, `ext-swoole`, Symfony 7.4 or 8.x, and
`swoole-bundle/swoole-bundle` with coroutines enabled.

## Quick start

In a Symfony app already running on swoole-bundle, install the Scheduler integration
and make sure Symfony Messenger is enabled.

```bash
composer require mleczakm/swoole-bundle-scheduler
```

Add the bundle to the array in `config/bundles.php`.

```php
SwooleBundle\Scheduler\SwooleBundleSchedulerBundle::class => ['all' => true],
```

Add `config/packages/swoole_bundle_scheduler.yaml`. The `swoole` block enables
coroutines. If your application already sets this option, keep the setting in its
existing Swoole configuration.

```yaml
swoole:
    platform:
        coroutines:
            enabled: true

swoole_bundle_scheduler:
    enabled: true
```

Copy [MainSchedule.php](examples/Schedule/MainSchedule.php),
[SampleTask.php](examples/Message/SampleTask.php), and
[SampleTaskHandler.php](examples/Message/SampleTaskHandler.php) into
`src/Scheduler/`. The classes use the `App\Scheduler` namespace and Symfony's
default service discovery and autoconfiguration.

The schedule sends a `SampleTask` every 10 seconds.

```php
public function getSchedule(): Schedule
{
    return (new Schedule())->add(
        RecurringMessage::every('10 seconds', new SampleTask('every 10 seconds')),
    );
}
```

Start the server in the foreground.

```bash
php bin/console swoole:server:run
```

With no async routing for `SampleTask`, the handler prints
`SampleTask executed (every 10 seconds)` to the server console. When switching an
existing application, stop any separate `messenger:consume scheduler_<name>`
consumer for schedules you run inside Swoole to avoid duplicate dispatch.

## Running in production

- The loop runs in HTTP worker 0. A one-shot timer wakes at the next due time,
  with `interval` (60 seconds by default) as the maximum idle wait. A failed
  pass is logged and the loop retries on a later pass.
- Messenger routing still applies. Route slow work to an async transport with
  a consumer to keep it out of the scheduler's HTTP worker.
- Shared memory coordinates ownership during worker reloads within one Swoole
  server. If several server instances run the same schedule, use
  `Schedule::lock()` with a shared lock store.
- Use a stateful schedule backed by a persistent cache if the schedule should
  account for missed runs after a restart.

See [usage and migration to 0.3](docs/usage.md) for all settings and upgrade
steps, [production hardening](docs/production-hardening.md) for watchdog and
health check behavior, and [examples](examples/README.md) for a daily cron
schedule and a custom scheduler. The [Kiddo lab notes](dev/kiddo/README.md)
contain the worker reload and failure recovery experiments.
