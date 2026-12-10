# school-os/module-api

The public module API of School OS: the only classes a module may use besides its own, the PSR interfaces and PHP
itself. A module built on it runs on every host that provides a compatible version.

- `src/`: interfaces, `final readonly` value objects and one exception. No host class, no database schema, no
  framework.
- `api.txt`: the recorded public surface, kept true by `tests/ApiSnapshotTest.php`.
- Dependencies: `psr/log`, `psr/clock`, `psr/http-message`, `psr/http-server-handler`.

## Install

The package comes from its release repository:

```json
{
    "repositories": [
        {"type": "vcs", "url": "https://github.com/<owner>/module-api"},
        {"type": "vcs", "url": "https://github.com/<owner>/module-testkit"}
    ],
    "require": {"school-os/module-api": "^2"},
    "require-dev": {"school-os/module-testkit": "^2"}
}
```

`school-os/module-testkit` is the module's development dependency for its own tests.

## A module

```php
final class NotesModule implements Module
{
    public function manifest(): Manifest
    {
        return new Manifest('example_notes', tables: ['example_notes']);
    }

    public function register(Registrar $registrar): void
    {
        $registrar->mainModule(new MainModule('Notes', 'bi-journal-text', [new Screen('Notes', 'example_notes', 'bi-journal-text')]));
        $registrar->route(Route::get('/example_notes', NotesPage::class)->screen('example_notes'));
        $registrar->setting('retention_days', Setting::integer(1, 3660)->default(365)->describe('days a note is kept'));
        $registrar->job(new Job('example-notes-retention', '15 3 * * *', 'Delete old notes', NotesRetention::class, dataLifecycle: true));
        $registrar->studentPortalModule(new StudentPortalModule('notes', 'Notes', NotesPortal::class));
    }
}
```

The host builds the module's classes (`NotesPage`, `NotesRetention`, `NotesPortal` and what they need) by their
constructors. A constructor may take:

- this API's ports: `Data\Database`, `Auth\Actor`, `Auth\Permissions`, `School\Institution`, `Settings\Settings`, `Http\Page`;
- `Psr\Log\LoggerInterface` (the module's own log channel), `Psr\Clock\ClockInterface`,
  `Psr\Http\Message\ResponseFactoryInterface`, `Psr\Http\Message\StreamFactoryInterface`;
- the module's own classes (built the same way, one instance per request or job run).

Anything else is a startup error of the host, named with the class and the parameter: a module never gets the
container, a host class or a service the host did not bind.

The request handlers are PSR-15 handlers: they get a PSR-7 request (the route's placeholders as attributes, the
parsed body for a form) and return a PSR-7 response, usually `Page::render()`. The host checks the login and the rights
of the route before the handler runs.

A `Notification\Notification` registers a staff notification (its code, unique in the installation, and its event): it
shows in the users' notification settings, grouped under the module's first main module; `Notification\StaffNotifier`
sends it.

## Permissions

A module declares rights, it never grants them. The declarations are an optional interface, `Auth\PermissionRegistrar`:
a module calls them when `$registrar instanceof PermissionRegistrar`.

- `permissionBundle()` offers a versioned bundle of the module's own rights (`<module>.<bundle>`: its screens' `_o`/`_i`
  keys and its main module's action rights) with the position types it expects;
- `permission()` marks an own right sensitive (never passed to a substitute) or unit-scoped;
- `positionType()` declares a functional position type (`<module>.<type>`).

The host offers a bundle to the rights administrator, who approves it as a role; installing, updating or switching the
module grants nothing, and a switched-off module's rights open nothing. `Auth\Permissions` (a constructor port) reads
the effective rights of the module's own rights only: `allows()`, `holders()`, `units()`.

## Rules a module keeps

- It uses only this package, the PSR interfaces, PHP and its own namespace (checked by `vendor/bin/module-boundary`
  of `school-os/module-testkit`).
- Its SQL names only the tables of its manifest.
- Its static files are in `public/` (served at `/assets/modules/<name>/`), its help chapters in `docs/help/`, its
  tables' schema in its own migrations in `database/migrations/` (run by the host after the core's; removing the module
  drops nothing).

## Development

```sh
composer install
vendor/bin/phpunit
vendor/bin/phpstan analyse -c phpstan.neon.dist
php bin/snapshot.php > api.txt   # after a change of the public surface
```

## Versions

[SemVer](https://semver.org/), recorded in `CHANGELOG.md`; a version is the tag `X.Y.Z` (without `v`). A change that
can break a module (a removed or changed member of `api.txt`, a new method of an interface a module implements, a
stricter rule) is a major version, an addition a minor one. A published version never changes. The package is
developed in the School OS repository (see Source below).

## Source

This package is developed in the School OS repository. Its release repository is a one-way, automatic export with
one snapshot per released version, traceable to its source. Nothing is developed in the release repository and nothing
is merged back from it; a change goes into the School OS repository and reaches the package with its next released
version.

## Licence

Copyright 2026 Frank Tamás. Licensed under the Apache License, Version 2.0 (`LICENSE`, `NOTICE`). A version released
before this licence keeps the terms it was released under.

Developing against the School OS development image (`ghcr.io/<owner>/school-os-dev`) is subject to the School OS
Development License, not to this package's licence. Its full text, with the licence structure it builds on, is
published with the integration contract: https://github.com/digiszter/integration-contract/tree/main/school-os-license
(each version under the tag of the contract version that carried it).
