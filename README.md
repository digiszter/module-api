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

- this API's ports: `Data\Database`, `Auth\Actor`, `School\Institution`, `Settings\Settings`, `Http\Page`;
- `Psr\Log\LoggerInterface` (the module's own log channel), `Psr\Clock\ClockInterface`,
  `Psr\Http\Message\ResponseFactoryInterface`, `Psr\Http\Message\StreamFactoryInterface`;
- the module's own classes (built the same way, one instance per request or job run).

Anything else is a startup error of the host, named with the class and the parameter: a module never gets the
container, a host class or a service the host did not bind.

The request handlers are PSR-15 handlers: they get a PSR-7 request (the route's placeholders as attributes, the
parsed body for a form) and return a PSR-7 response, usually `Page::render()`. The host checks the login and the rights
of the route before the handler runs.

## Rules a module keeps

- It uses only this package, the PSR interfaces, PHP and its own namespace (`school-os/module-testkit` checks it on the
  syntax tree: `vendor/bin/module-boundary`).
- Its SQL names only the tables of its manifest.
- Its static files are in `public/` of the package (served at `/assets/modules/<name>/`), its help chapters in
  `docs/help/`, its tables' schema as its own migrations in `database/migrations/` (run by the host's migration
  runner after the core's; removing the module drops nothing).

## Versions and release

SemVer, recorded in `CHANGELOG.md`. The package has no `version` field: the version is its tag when it lives in its own
repository; inside the School OS repository the host pins it in its path repository (`options.versions`). The
directory can be split into its own repository as it is (`git subtree split --prefix packages/module-api`), with this
`composer.json`, tests and static analysis (`composer install && vendor/bin/phpunit && vendor/bin/phpstan analyse -c
phpstan.neon.dist`), which need nothing of the host.

A release, in the School OS repository's pull request that closes it:

1. every change of the surface is in `api.txt` (`php bin/snapshot.php > api.txt`) and has its line in `CHANGELOG.md`,
   under the version's heading, `## X.Y.Z (unreleased)` while it is open;
2. the heading gets the release date instead (`## X.Y.Z (YYYY-MM-DD)`); a dated version is closed: a later change goes
   under a new heading, never into a released one;
3. the host's path repository names the same version (the root `composer.json`, `options.versions`; the contract test
   compares it with the first heading), and `school-os/module-testkit` gets a version of the same major with its own
   dated heading;
4. after the merge, the merge commit on `main` is tagged `module-api-vX.Y.Z` and `module-testkit-vX.Y.Z`. Publishing
   the split repositories (`vX.Y.Z` tags there, Packagist) is the export of #1856, not part of a release here.

The licence is that of the School OS repository it comes from.
