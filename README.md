# school-os/module-api

The public module API of School OS: the only classes a module may use besides its own, the PSR interfaces and PHP
itself. A module built on it runs on every host that provides a compatible version, and a host can change everything
behind it.

- `src/`: interfaces, `final readonly` value objects and one exception. No host class, no database schema, no
  framework.
- `api.txt`: the recorded public surface; `tests/ApiSnapshotTest.php` keeps it true (`php bin/snapshot.php > api.txt`
  after a change, and an entry in `CHANGELOG.md`).
- Dependencies: `psr/log`, `psr/clock`, `psr/http-message`, `psr/http-server-handler`. Nothing else.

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
        $registrar->mainModule(new MainModule('Példamodul', 'bi-journal-text', [new Screen('Jegyzetek', 'example_notes', 'bi-journal-text')]));
        $registrar->route(Route::get('/example_notes', NotesPage::class)->screen('example_notes'));
        $registrar->setting('retention_days', Setting::integer(1, 3660)->default(365)->describe('days a note is kept'));
        $registrar->job(new Job('example-notes-retention', '15 3 * * *', 'Régi jegyzetek törlése', NotesRetention::class, dataLifecycle: true));
        $registrar->studentPortalModule(new StudentPortalModule('peldamodul', 'Példamodul', NotesPortal::class));
    }
}
```

A `Notification\Notification` registers a staff notification (its code, unique in the installation, and its event):
it shows in the users' notification settings (switchable by channel, the host's default: in the application on, by
e-mail off), grouped under the module's first main module; `Notification\StaffNotifier` sends it.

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

## Permissions (D-26)

A module declares, it never grants. The declarations are an optional interface of their own, `Auth\PermissionRegistrar`
(`Registrar` is unchanged, so an older registrar implementation stays valid): a module calls them when
`$registrar instanceof PermissionRegistrar`. `permissionBundle()` offers a versioned bundle of the module's own rights
(`<module>.<bundle>`, its screens' `_o`/`_i` keys and its main module's action rights) with the position types it
expects; `permission()` marks an own right sensitive (never passed to a substitute) or unit-scoped; `positionType()`
declares a functional position type (`<module>.<type>`). The host offers the bundle to the rights administrator, who
approves it as a role with its effect previewed; installing, updating or switching the module grants nothing, and a
switched-off module's rights open nothing. `Auth\Permissions` (a constructor port) reads the effective rights for the
module's own rights only: `allows()`, `holders()`, `units()`; any other right is never held. The test kit's
`FakePermissions` and `RecordingRegistrar::ownRightProblems()` give the same without a host.

## Rules a module keeps

- It uses only this package, the PSR interfaces, PHP and its own namespace (`school-os/module-testkit` checks it on the
  syntax tree: `vendor/bin/module-boundary`).
- Its SQL names only the tables of its manifest.
- Its static files are in `public/` of the package (served at `/assets/modules/<name>/`), its help chapters in
  `docs/help/`, its tables' schema as its own migrations in `database/migrations/` (run by the host's migration
  runner after the core's; removing the module drops nothing).

## Versions and release

SemVer, recorded in `CHANGELOG.md`. The package has no `version` field: in its release repository the version is its
tag; inside the School OS repository the host pins it in its path repository (`options.versions`). The directory's own
`composer.json`, tests and static analysis (`composer install && vendor/bin/phpunit && vendor/bin/phpstan analyse -c
phpstan.neon.dist`) need nothing of the host.

A release is made by the School OS repository's automation, never by hand. The change is committed with its
Conventional Commits type (`fix`, `feat`, `!` for a breaking one), then `tools/package-export/prepare.sh` in the same pull
request writes what follows from it: the surface's snapshot (`api.txt`), the next version and its `CHANGELOG.md` section
(dated, with the fingerprint of the files the release ships), and every copy of the version the host needs (its path
repositories' `options.versions`, `composer.lock`). A file of the package that changed without a release, or a change of
the surface whose commits do not say it (a removal without `!`, an addition without `feat`), fails the pull request's
check. After the merge the version is exported (`tools/package-export`: one commit per release in the release
repository, a tag `X.Y.Z` without `v`, as the host reads the installed version; the Composer archive, the manifest and
`SHA256SUMS`), tried (`tools/modules/package-release-trial.sh`) and published, never with force, a tag never moved, a
published version never changed.
