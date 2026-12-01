<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use SchoolOs\ModuleApi\Http\Route;
use SchoolOs\ModuleApi\InvalidRegistration;
use SchoolOs\ModuleApi\Job\Job;
use SchoolOs\ModuleApi\Job\JobPolicy;
use SchoolOs\ModuleApi\Kiosk\Kiosk;
use SchoolOs\ModuleApi\Kiosk\KioskUsers;
use SchoolOs\ModuleApi\Manifest;
use SchoolOs\ModuleApi\Menu\MainModule;
use SchoolOs\ModuleApi\Menu\Screen;
use SchoolOs\ModuleApi\Notification\DirectMail;
use SchoolOs\ModuleApi\Notification\Notification;
use SchoolOs\ModuleApi\Portal\StudentPortalModule;
use SchoolOs\ModuleApi\Settings\Setting;
use SchoolOs\ModuleApi\Tests\Fixture\SampleHandler;
use SchoolOs\ModuleApi\Tests\Fixture\SampleJob;
use SchoolOs\ModuleApi\Tests\Fixture\SamplePortal;

/** The value objects refuse what the host could not register, when they are made. */
final class RegistrationTest extends TestCase
{
    public function testValidRegistrations(): void
    {
        $route = Route::get('/sample_notes/{id:\d+}', SampleHandler::class)->screen('sample_notes')->requires('sample_notes_edit');
        $this->assertSame(['GET', '/sample_notes/{id:\d+}', ['sample_notes_o', 'sample_notes_edit']], [$route->method, $route->path, $route->neededRights()]);
        $this->assertSame(['sample_notes'], (new Manifest('sample_notes', ['sample_notes']))->tables);
        $main = new MainModule('Minta', 'bi-journal-text', [new Screen('Jegyzetek', 'sample_notes', 'bi-journal-text')], ['sample_notes_edit' => 'Szerkesztés']);
        $this->assertSame('sample_notes', $main->homeScreen(), 'the first screen');
        $two = [new Screen('Jegyzetek', 'sample_notes', 'bi-journal-text'), new Screen('Címkék', 'sample_tags', 'bi-tags')];
        $this->assertSame('sample_tags', (new MainModule('Minta', 'bi-journal-text', $two, home: 'sample_tags'))->homeScreen());
        $this->assertTrue((new Job('sample-notes-retention', '15 3 * * *', 'Régi jegyzetek törlése', SampleJob::class, dataLifecycle: true))->dataLifecycle);
        $this->assertNull((new Job('sample-job', '15 3 * * *', 'Minta', SampleJob::class))->policy, 'the host\'s defaults');
        $this->assertSame([JobPolicy::NORMAL, 900, 300, JobPolicy::RERUN], array_values((array) new JobPolicy()));
        $policy = new JobPolicy(JobPolicy::CRITICAL, maxRuntimeSeconds: 120, lateToleranceSeconds: 600, retry: JobPolicy::NONE);
        $this->assertSame($policy, (new Job('sample-job', '15 3 * * *', 'Minta', SampleJob::class, policy: $policy))->policy);
        $this->assertSame('mintamodul', (new StudentPortalModule('mintamodul', 'Mintamodul', SamplePortal::class))->key);
        $notification = new Notification('sample_notes', 'new_note', 'Minta – új jegyzet', 'Ha valaki új jegyzetet ír.');
        $this->assertSame(['sample_notes', 'new_note'], [$notification->code, $notification->event]);
        $this->assertTrue((new DirectMail('invitation', 'Meghívó a vendégnek', 'külső vendég'))->followsMailSwitch);
        $kiosk = self::kiosk(host: 'sample_kiosk', mailSender: 'sample_kiosk', actions: ['notes' => 'Jegyzetek']);
        $this->assertSame(['sample-kiosk', 'sample', 'sample_kioszk', 2], [$kiosk->app, $kiosk->usage, $kiosk->session, count($kiosk->routes)]);
    }

    /**
     * A kiosk of two routes (its page and an API call), with the given parts instead.
     *
     * @param ?list<Route> $routes
     * @param array<string,string> $actions
     * @param ?class-string<KioskUsers> $users
     */
    private static function kiosk(string $app = 'sample-kiosk', ?array $routes = null, string $usage = 'sample', string $session = 'sample_kioszk',
        string $host = '', string $mailSender = '', array $actions = [], ?string $users = null, string $usersGroup = ''): Kiosk
    {
        return new Kiosk($app, 'Minta kioszk', $routes ?? [Route::get('/', SampleHandler::class), Route::post('/api/notes', SampleHandler::class)],
            $usage, $session, $host, $mailSender, actions: $actions, users: $users, usersGroup: $usersGroup);
    }

    public function testASettingIsImmutableData(): void
    {
        $base = Setting::integer(1, 3660);
        $setting = $base->default(365)->describe('days a note is kept');

        $this->assertFalse($base->hasDefault);
        $this->assertSame([Setting::INTEGER, 1, 3660, true, 365, 'days a note is kept', false],
            [$setting->type, $setting->min, $setting->max, $setting->hasDefault, $setting->default, $setting->description, $setting->required]);
        $this->assertTrue($setting->required()->required);
        $this->assertFalse($setting->required()->hasDefault);
        $this->assertSame(Setting::STRING, Setting::listOf(Setting::string()->nonEmpty())->item?->type);
    }

    /** @return iterable<string,array{\Closure():mixed}> */
    public static function invalid(): iterable
    {
        yield 'module name' => [static fn (): Manifest => new Manifest('Sample-Notes')];
        yield 'table twice' => [static fn (): Manifest => new Manifest('sample', ['sample_a', 'sample_a'])];
        yield 'route path' => [static fn (): Route => Route::get('sample', SampleHandler::class)];
        yield 'right key' => [static fn (): Route => Route::get('/sample', SampleHandler::class)->requires('Sample Right')];
        yield 'home screen' => [static fn (): MainModule => new MainModule('Minta', 'bi-journal-text', [new Screen('Jegyzetek', 'sample_notes', 'bi-journal-text')], home: 'sample_tags')];
        yield 'screen icon' => [static fn (): Screen => new Screen('Jegyzetek', 'sample_notes', 'journal')];
        yield 'no screen' => [static fn (): MainModule => new MainModule('Minta', 'bi-journal-text', [])];
        yield 'job cron' => [static fn (): Job => new Job('sample-job', '15 3 * *', 'Minta', SampleJob::class)];
        yield 'job name' => [static fn (): Job => new Job('Sample job', '15 3 * * *', 'Minta', SampleJob::class)];
        yield 'job importance' => [static fn (): JobPolicy => new JobPolicy('urgent')];
        yield 'job max runtime' => [static fn (): JobPolicy => new JobPolicy(maxRuntimeSeconds: 59)];
        yield 'job late tolerance' => [static fn (): JobPolicy => new JobPolicy(lateToleranceSeconds: 60)];
        yield 'job retry' => [static fn (): JobPolicy => new JobPolicy(retry: 'always')];
        yield 'portal key' => [static fn (): StudentPortalModule => new StudentPortalModule('minta_modul', 'Minta', SamplePortal::class)];
        yield 'integer limits' => [static fn (): Setting => Setting::integer(10, 1)];
        yield 'notification code' => [static fn (): Notification => new Notification('sample-notes', 'new', 'Minta', 'Ha új van.')];
        yield 'notification event' => [static fn (): Notification => new Notification('sample_notes', 'New', 'Minta', 'Ha új van.')];
        yield 'notification label' => [static fn (): Notification => new Notification('sample_notes', 'new', ' ', 'Ha új van.')];
        yield 'direct mail kind' => [static fn (): DirectMail => new DirectMail('Invitation', 'Meghívó', 'vendég')];
        yield 'direct mail recipient' => [static fn (): DirectMail => new DirectMail('invitation', 'Meghívó', ' ')];
        yield 'pattern' => [static fn (): Setting => Setting::integer()->pattern('/^a$/')];
        yield 'kiosk name' => [static fn (): Kiosk => self::kiosk(app: 'Sample_Kiosk')];
        yield 'kiosk usage key' => [static fn (): Kiosk => self::kiosk(usage: 'sample-usage')];
        yield 'kiosk session' => [static fn (): Kiosk => self::kiosk(session: 'Sample Session')];
        yield 'kiosk host' => [static fn (): Kiosk => self::kiosk(host: 'sample.kiosk')];
        yield 'kiosk without a route' => [static fn (): Kiosk => self::kiosk(routes: [])];
        yield 'kiosk route twice' => [static fn (): Kiosk => self::kiosk(routes: [Route::get('/', SampleHandler::class), Route::get('/', SampleHandler::class)])];
        yield 'kiosk route of a screen' => [static fn (): Kiosk => self::kiosk(routes: [Route::get('/', SampleHandler::class)->screen('sample_notes')])];
        yield 'kiosk route with a right' => [static fn (): Kiosk => self::kiosk(routes: [Route::get('/', SampleHandler::class)->requires('sample_notes_edit')])];
        yield 'kiosk users without a group' => [static fn (): Kiosk => self::kiosk(users: KioskUsers::class)];
        yield 'kiosk API without a usage key' => [static fn (): Kiosk => self::kiosk(usage: '')];
        yield 'kiosk actions without a usage key' => [static fn (): Kiosk => self::kiosk(routes: [Route::get('/', SampleHandler::class)], usage: '', actions: ['notes' => 'Jegyzetek'])];
        yield 'former key of a required setting' => [static fn (): Setting => Setting::string()->required()->formerly('integrations.sample.url')];
        yield 'required setting with a former key' => [static fn (): Setting => Setting::string()->formerly('integrations.sample.url')->required()];
        yield 'former key outside the integrations' => [static fn (): Setting => Setting::string()->formerly('school.sample_url')];
    }

    /** An unattended display (nobody operates it): no usage key, no API, not in the usage statistics. */
    public function testADisplayKioskHasNoUsageKey(): void
    {
        $kiosk = self::kiosk(routes: [Route::get('/', SampleHandler::class)], usage: '');
        $this->assertSame('', $kiosk->usage);
    }

    public function testASettingNamesItsFormerPlace(): void
    {
        $setting = Setting::string()->default('')->formerly('integrations.sample_feed.list_url')->describe('the list');
        $this->assertSame('integrations.sample_feed.list_url', $setting->formerly, 'kept through the later steps');
        $this->assertNull(Setting::string()->formerly);
    }

    #[DataProvider('invalid')]
    public function testInvalidRegistrationsAreRefused(\Closure $make): void
    {
        $this->expectException(InvalidRegistration::class);
        $make();
    }
}
