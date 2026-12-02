<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi;

use SchoolOs\ModuleApi\Auth\AccessSource;
use SchoolOs\ModuleApi\Auth\Role;
use SchoolOs\ModuleApi\Calendar\CalendarSource;
use SchoolOs\ModuleApi\Data\AccountData;
use SchoolOs\ModuleApi\Data\ParentDeleteBlocker;
use SchoolOs\ModuleApi\Data\Reference;
use SchoolOs\ModuleApi\Data\StudentData;
use SchoolOs\ModuleApi\Data\YearEndStep;
use SchoolOs\ModuleApi\Http\Route;
use SchoolOs\ModuleApi\Integration\IntegrationAdapter;
use SchoolOs\ModuleApi\Integration\IntegrationFunction;
use SchoolOs\ModuleApi\Job\Job;
use SchoolOs\ModuleApi\Kiosk\Kiosk;
use SchoolOs\ModuleApi\Menu\MainModule;
use SchoolOs\ModuleApi\Menu\PlacedScreen;
use SchoolOs\ModuleApi\Notification\DirectMail;
use SchoolOs\ModuleApi\Notification\Notification;
use SchoolOs\ModuleApi\Notification\StudentChannel;
use SchoolOs\ModuleApi\Overview\DaySectionSource;
use SchoolOs\ModuleApi\Overview\HighlightSource;
use SchoolOs\ModuleApi\Overview\HomeroomSectionSource;
use SchoolOs\ModuleApi\Overview\LiveSlideSource;
use SchoolOs\ModuleApi\Overview\UpcomingSource;
use SchoolOs\ModuleApi\Portal\DayItemSource;
use SchoolOs\ModuleApi\Portal\OpeningNoticeSource;
use SchoolOs\ModuleApi\Portal\ParentPortalModule;
use SchoolOs\ModuleApi\Portal\StudentPortalModule;
use SchoolOs\ModuleApi\Rooms\BookingLink;
use SchoolOs\ModuleApi\Rooms\BookingParticipantSource;
use SchoolOs\ModuleApi\Rooms\BookingSource;
use SchoolOs\ModuleApi\Rooms\ReceptionVisitorSource;
use SchoolOs\ModuleApi\Rooms\RoomRequestSource;
use SchoolOs\ModuleApi\Settings\FieldGroup;
use SchoolOs\ModuleApi\Settings\Setting;
use SchoolOs\ModuleApi\Settings\SettingsPage;
use SchoolOs\ModuleApi\Settings\TimedSwitch;
use SchoolOs\ModuleApi\Setup\Requirement;

/**
 * What a module registers ({@see Module::register()}). Every registration is a value object checked when it is made;
 * the host checks the whole set (names unique within the module, no collision with the core or another module).
 */
interface Registrar
{
    /** A main module of the staff menu with its screens and action rights. */
    public function mainModule(MainModule $mainModule): void;

    /** An HTTP route of the staff application, handled by one of the module's request handlers. */
    public function route(Route $route): void;

    /** A scheduled job. */
    public function job(Job $job): void;

    /** A key of the module's block in the `modules` section of the settings, checked at every start. */
    public function setting(string $name, Setting $setting): void;

    /** A module of the student portal: its tile on the start page and its own page. */
    public function studentPortalModule(StudentPortalModule $module): void;

    /** A module of the parent portal: its tile on the parents' start page and its own page. */
    public function parentPortalModule(ParentPortalModule $module): void;

    /**
     * A stylesheet of the module's portal pages: a path among the module's static files (`portal/notes.css`), loaded on
     * every page of the student and the parent portal while the module is on.
     */
    public function portalStylesheet(string $path): void;

    /** A kiosk of the module: a public site of its own host name, served by the host's common kiosk entry point. */
    public function kiosk(Kiosk $kiosk): void;

    /** A staff notification: its code and event in the users' notification settings. */
    public function notification(Notification $notification): void;

    /** A kind of letter to an address without a user account (a parent, an applicant, an outside guest). */
    public function directMail(DirectMail $mail): void;

    /** A role of the module: a menu screen with this role is shown to whom its rule holds for. */
    public function role(Role $role): void;

    /** A settings screen built by the host from editable settings. */
    public function settingsPage(SettingsPage $page): void;

    /** Editable settings without a settings screen (the module edits them on a screen of its own). */
    public function editableSettings(FieldGroup $group): void;

    /** What happens to the module's rows of a deleted user account (once per module). */
    public function accountData(AccountData $accountData): void;

    /** Something the module needs set up to work, for the installation's setup page. */
    public function setupRequirement(Requirement $requirement): void;

    /** A screen of the module in another main module's menu (the host's, e.g. the teachers' own tasks). */
    public function placedScreen(PlacedScreen $screen): void;

    /** A switch of the module's editable settings that opens or closes by itself at the times set beside it. */
    public function timedSwitch(TimedSwitch $switch): void;

    /** A channel of the student notifications the module sends on. */
    public function studentChannel(StudentChannel $channel): void;

    /**
     * A news letter to the students when something of the module opens (`$key`: lower-case letters, digits and -, start
     * it with the module's code; the host remembers by it that the letter went out).
     *
     * @param class-string<OpeningNoticeSource> $source
     */
    public function openingNotice(string $key, string $source): void;

    /**
     * The module's entries in the staff members' calendars.
     *
     * @param class-string<CalendarSource> $source
     */
    public function calendarSource(string $source): void;

    /**
     * A card at the top of the staff members' overview.
     *
     * @param class-string<HighlightSource> $source
     */
    public function overviewHighlight(string $source): void;

    /**
     * A section on the homeroom teacher's class page.
     *
     * @param class-string<HomeroomSectionSource> $source
     */
    public function homeroomSection(string $source): void;

    /**
     * The module's visitors on the reception's list.
     *
     * @param class-string<ReceptionVisitorSource> $source
     */
    public function receptionVisitors(string $source): void;

    /**
     * A live slide on the school's displays (`$key`: lower-case letters, digits and _, start it with the module's code;
     * the shows store it).
     *
     * @param class-string<LiveSlideSource> $source
     */
    public function liveSlide(string $key, string $source): void;

    /**
     * The module's lines of a student's day on the student and the parent portal.
     *
     * @param class-string<DayItemSource> $source
     */
    public function portalDayItems(string $source): void;

    /** A source of room bookings the module manages ({@see \SchoolOs\ModuleApi\Rooms\RoomBookings}). */
    public function bookingSource(BookingSource $source): void;

    /** A table of the manifest with rows of students: deleted and listed with the student's data. */
    public function studentData(StudentData $data): void;

    /** A column of a manifest table that holds a teacher's registry id ({@see \SchoolOs\ModuleApi\Directory\Teacher::$id}). */
    public function teacherReference(Reference $reference): void;

    /** A column of a manifest table that holds a room's name ({@see \SchoolOs\ModuleApi\Rooms\Room::$name}). */
    public function roomNameReference(Reference $reference): void;

    /** A column of a manifest table that holds a room's registry id ({@see \SchoolOs\ModuleApi\Rooms\BookableRoom::$id}). */
    public function roomIdReference(Reference $reference): void;

    /**
     * A kind of a room booking's participants: the module's items whose students a booking concerns.
     *
     * @param class-string<BookingParticipantSource> $source
     */
    public function bookingParticipants(string $source): void;

    /** A room's owner may tie a booking to one of the module's items in the booking form. */
    public function bookingLink(BookingLink $link): void;

    /**
     * The outcome of the room requests of a booking source of the module ({@see \SchoolOs\ModuleApi\Rooms\ItemBookings::request()}).
     *
     * @param class-string<RoomRequestSource> $handler
     */
    public function roomRequestSource(string $source, string $handler): void;

    /**
     * A role the module's data gives staff accounts, in the host's user list (`$kind`: lower-case letters, digits and _,
     * start it with the module's code; `$before`: the kind it is listed before).
     *
     * @param class-string<AccessSource> $source
     */
    public function accessSource(string $kind, string $source, string $before = ''): void;

    /**
     * The module's section on the day cards of the staff overview.
     *
     * @param class-string<DaySectionSource> $source
     */
    public function overviewDaySection(string $source): void;

    /**
     * The module's lines in the staff overview's upcoming list.
     *
     * @param class-string<UpcomingSource> $source
     */
    public function overviewUpcoming(string $source): void;

    /**
     * A column of a manifest table that holds a parent's registry id ({@see \SchoolOs\ModuleApi\Directory\Guardian::$id}):
     * when the registry merges two parents, the host rewrites the column too (the module switched off as well).
     */
    public function parentReference(Reference $reference): void;

    /** A manifest table whose row (of a {@see parentReference()} column) keeps the parent from being deleted. */
    public function parentDeleteBlocker(ParentDeleteBlocker $blocker): void;

    /**
     * The module's own step of the school year's rollover (once per module; it runs for a switched-off module too).
     *
     * @param class-string<YearEndStep> $step
     */
    public function yearEndStep(string $step): void;

    /**
     * A function of the integration contract the module owns (D-24): its id starts with the module's name, its port and
     * its handler of pushed messages are the module's. The installation binds its instances to adapters in its settings
     * (`adapters.<module>.<function>.<instance>`); the module reaches them through
     * {@see \SchoolOs\ModuleApi\Integration\Adapters}.
     */
    public function integrationFunction(IntegrationFunction $function): void;

    /**
     * An in-process adapter of a function, the module's or another's (D-24): its provider id starts with the module's
     * name, its class implements the function's port and is built in the module's own container, for each call with the
     * called instance bound ({@see \SchoolOs\ModuleApi\Integration\BoundInstance}). Registering it binds nothing: the
     * installation names it in its settings.
     */
    public function integrationAdapter(IntegrationAdapter $adapter): void;
}
