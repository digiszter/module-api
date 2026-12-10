# Changelog

Every change of the public surface (`api.txt`) has an entry here, under the version it goes into. The versioning is
[SemVer](https://semver.org/): a change that can break a module (a removed or changed signature, a new method of an
interface a module implements, a stricter rule) is a new major version; an addition is a minor one.

## 2.4.3 (2026-12-10)
<!-- release-inputs: sha256:64f857b0cf5391b69e41b649d4616510a867a9fe0a3b6b4d837e5dab92c8a2d1 -->

- docs(packages): point to the public text of the School OS development licence
- fix(packages): link the development licence's real public place instead of a placeholder

## 2.4.2 (2026-12-10)
<!-- release-inputs: sha256:56efb0b10ee5bcd7dfb18fb90203b7611528fb5295b89363562816079c24bead -->

- docs(packages): license the module API, test kit and integration contract under Apache-2.0

## 2.4.1 (2026-12-03)
<!-- release-inputs: sha256:c0f345d7aee57b9b0d74546bf99685ef0665894cf99dd6227a44c770254ea095 -->

- docs(packages): make the exported components' texts generic and English
- docs(packages): give the test kit's standalone setup and drop commit and pull request wording

## 2.4.0 (2026-12-02)
<!-- release-inputs: sha256:f2536a504e5d477a127e0ad8842768837125d38b656a8a280d19e64ee5a8ee0e -->

- feat(package-export): guard the module API's and the contract's compatibility boundaries

## 2.3.1 (2026-12-02)
<!-- release-inputs: sha256:0a3221887fb679755895683607c1d370ee0dbdc59672fa4ac89e5b27be5bd892 -->

- `ExternalCalendar\CalendarProvider` and `ExternalCalendar\BoundEvents`: every call that reaches the calendar also names
  `Integration\OutboundFailure` in its `@throws`, the failure of the adapter's outbound call. Docblocks only, no
  signature changes.

## 2.3.0 (2026-12-02)

- `core.calendar` 1.1 (#1948): the optional capability `bound` (`ExternalCalendar\CalendarProvider::BOUND`) and its
  interface `ExternalCalendar\BoundEvents`, which a provider declaring it implements beside `CalendarProvider`: the events
  the host bound to its own records itself (an event made in the calendar and taken over by an import), read, written,
  deleted by the id the host names (`bound()`, `writeBound()`, `deleteBound()`), and a series' occurrences, the cancelled
  ones too (`occurrences()`). The provider writes only the event named, and every other rule of the port holds.
  `CalendarProvider::VERSION` is `1.1`; a 1.0 adapter still fits (it lacks the capability). The test kit's
  `FakeCalendarProvider` and `CalendarConformance` from `school-os/module-testkit` 2.3.0.

## 2.2.0 (2026-12-02)

- The port of the core function `core.directory` 1.0 (#1942), vendor-neutral, in-process only:
  `ExternalDirectory\DirectoryProvider` (its id, version and the optional `search`, `accounts`, `credentials`, `delete`,
  `groups` and `group_write` capabilities; an account by its address or its stable id, a search, a create that never
  takes over, suspend and reactivate, a password, a delete, a group and its direct members, a group's create and change,
  a member's add and remove; every write by the id it was read with) with its value objects
  `ExternalDirectory\DirectoryAccount` (the stable id, the addresses, the name, suspended, administrator, guest),
  `ExternalDirectory\NewAccount`, `ExternalDirectory\DirectoryGroup`, `ExternalDirectory\DirectoryMember` (an account, a
  group or an outside address), `ExternalDirectory\DirectoryAddress` (the address rule) and
  `ExternalDirectory\DirectoryRefusal` (exists, gone, forbidden, protected, unsupported). The test kit's
  `FakeDirectoryProvider` and `DirectoryConformance` from `school-os/module-testkit` 2.2.0.
- The port of the core function `core.website_feed` 1.0 (#1943), vendor-neutral, in-process only, read-only:
  `Website\WebsiteFeedSource` (the posters the website publishes, and a poster's image) with its value objects
  `Website\Poster` (a stable key, a title, the image's reference, a fingerprint that changes with the image, the first
  and the last day), `Website\PosterList` (at most 500 posters, unique keys; `complete` false when the adapter left out
  entries it could not read) and `Website\PosterImage` (JPEG or PNG, its signature checked, at most 8 MiB, the host's
  limit of a `core.website_feed` binding's outbound answer: a poster is a full portrait picture). The test kit's `FakeWebsiteFeed` and `WebsiteFeedConformance` from
  `school-os/module-testkit` 2.2.0.
- `Integration\Adapters`: a module may also ask for a core function the core offers to every module (one of public,
  read-only data, such as `core.website_feed`); the core's other functions stay `foreign` to a module.
- `Integration\BoundInstance` (#1948): the function instance an in-process adapter is built for. The host builds the
  adapter for each `Adapters::adapter()` call in its module's container with the called instance bound, so an adapter
  taking it in its constructor serves that instance and sends under it (`OutboundHttp::send()`): one installed adapter
  serves several instances, each with its own binding, without a setting naming the instance. An adapter that does not
  take it is unchanged.
- `Integration\OutboundHttp` documents the host's header placeholders (#1948): `{credential}`, and with a binding's
  `auth` block the token exchange's `{token}` and `{token:<account>}`. The host's behaviour is unchanged.

## 2.1.0 (2026-12-01)

- `Job\JobPolicy` and `Job::$policy` (D-23, #1872): how the host supervises a scheduled job — its importance
  (`normal`, `critical`), its maximum runtime and late tolerance in seconds, and its retry rule when the database
  connection breaks under a run (`rerun` once, or `none`: never run again blindly). Optional (null: the defaults, normal,
  900 s, 300 s, rerun, which fit a repeatable job), so an existing `Job` is unchanged. The host judges each job by it (overrunning,
  interrupted, failing, missed with the clock changes, slow; `bin/scheduler.php jobs`); it never stops a run.
- `View\View::themeAttributes()` and `View\View::themeHead()`: a page that draws its own frame (a kiosk) gets the
  host's colour theme for kiosks, the light or dark one by the device's setting, without a flash of the light one; its
  stylesheet uses the theme's colour roles. The host implements them; a module only calls them. The test kit's
  `TestView` has them from `school-os/module-testkit` 2.1.0, so a module's tests need that version with this one.
- The integration contract (D-24, `Integration\`): a module registers the functions it owns
  (`Registrar::integrationFunction()`, `Integration\IntegrationFunction`: a namespaced id, a `MAJOR.MINOR` contract version,
  a port interface, capabilities and the handler of pushed messages, `Integration\InboundHandler`) and in-process adapters
  of any function (`Registrar::integrationAdapter()`, `Integration\IntegrationAdapter`: a namespaced provider id, the
  version it implements, capabilities). `Integration\Compatibility` is the host's fit rule (same major, no newer minor,
  only the function's capabilities, the port implemented). New ports: `Integration\Adapters` (the installation's bound
  adapter of the module's own function, fail closed with `Integration\AdapterUnavailable` and its reason;
  `Integration\AdapterStatus` for a status line) and `Integration\OutboundHttp` (an adapter's https call, only to its
  binding's allowlist; `Integration\OutboundFailure`). Value objects: `Integration\ExternalId`, `Integration\InboundMessage`,
  `Integration\Outcome` (accepted, duplicate, transient, permanent, uncertain), `Integration\RetryPolicy`,
  `Integration\Freshness`. The host implements the ports and `Registrar`'s two new methods; the test kit's
  `RecordingRegistrar` records them from `school-os/module-testkit` 2.1.0.
- The port of the core function `core.printers` 1.0 (#1939), so a module package's in-process adapter can
  implement it with the API only: `Printing\PrintersSource` (its id, version and the `copy`/`scan` capabilities; a
  source's current snapshots) and its value objects `Printing\PrintCounterSnapshot` (one reading of one device: full or
  partial, the school day optional) and `Printing\PrintCounterReading` (an account's cumulative counters; a value the
  source does not report is null, never 0). `data()` gives the message's `data` of the HTTPS form
  (docs/sos/print-counters/schema-1.0.json). The host's evening job takes the bound adapter's snapshots.
- The port of the core function `core.entry_system` 1.0 (#1938), so a module package's in-process adapter of a door
  access system can implement it with the API only: `AccessControl\EntrySystemSource` (its id, version and the `people`
  capability; the events after the host's cursor, and the person directory) and its value objects
  `AccessControl\EntryEvent` (one pass: the source's stable event, person and door ids, the time with its offset, the
  normalised entry point and direction), `AccessControl\EntryEventBatch` (a batch and the cursor after it),
  `AccessControl\EntryPeople` (a full or partial person list) and `AccessControl\EntryPerson` (id, name, group, cards;
  no birth date). `data()` gives the message's `data` of the HTTPS form (docs/sos/entry-events/schema-1.0.json). The
  host's job takes the bound adapter's events every two minutes.
- The port of the core function `core.wifi` 1.0 (#1940), vendor-neutral: `Wifi\WifiControl` (its id, version and the
  optional `schedule`, `on_air` and `passwords` capabilities; a source's `report()`, `apply()` of the desired state and a
  network's `password()`, in-process only) with its value objects `Wifi\WifiReport` (a source's networks at one moment,
  complete or partial), `Wifi\WifiNetwork` (a stable id, the network name, the role `room`/`guest`/`other`, a room
  network's room number, the observed state where null is unknown, the applied generation, a local override),
  `Wifi\WifiOverride` (temporary or durable), `Wifi\WifiDesiredState` (one document with a generation and a validity, not
  a command queue), `Wifi\WifiDesiredNetwork` and `Wifi\WeekWindows` (the weekly on-windows in minutes). `data()` gives
  the HTTPS form's report and desired-state documents (docs/sos/wifi-control/).
- The port of the core function `core.calendar` 1.0 (#1941), vendor-neutral, in-process only:
  `ExternalCalendar\CalendarProvider` (its id, version and the optional `personal`, `attendees`, `notify`, `versions`,
  `changes` and `series` capabilities; the owner's managed events, every event of a period, `find()`, an idempotent
  `create()` per key, a field-scoped `update()`, `delete()`, the changes after a cursor and a series' rule) with its
  value objects `ExternalCalendar\CalendarRef` (a person's own or a shared calendar), `ExternalCalendar\EventTime` (a
  date, or a wall time with its IANA zone: a skipped time refused, a repeated one its first pass),
  `ExternalCalendar\CalendarEvent` (the content, the host's owner, key and private properties, the provider's id,
  version and status), `ExternalCalendar\Attendee`, `ExternalCalendar\EventRecurrence` (an RFC 5545 rule read from the
  calendar), `ExternalCalendar\CalendarChanges` and `ExternalCalendar\CalendarRefusal` (conflict, gone, forbidden,
  cursor expired, unsupported). The test kit's `FakeCalendarProvider` and `CalendarConformance` from
  `school-os/module-testkit` 2.1.0. Not the module calendar of a teacher's day (`Calendar\`): another thing.
- The permission contract (D-26, #1905): a module proposes, it never grants. `Auth\PermissionRegistrar::permissionBundle()` with
  `Auth\PermissionBundle` (a namespaced id `<module>.<name>`, a whole-number version, a name, the module's own rights,
  the position types it is meant for, whether it is for a unit's position): an offer the installation's rights admin
  approves as a role, with its effect shown; an update of the bundle is offered with its difference.
  `PermissionRegistrar::permission()` with `Auth\Permission`: what the module declares of one of its own rights (sensitive: never
  passed to a substitute; asked in an organisational unit). `PermissionRegistrar::positionType()` with `Auth\PositionType`: a
  functional position type (`<module>.<name>`, default name, most holders, unit) the admin may create positions of while
  the module is on; it grants nothing. New read-only port `Auth\Permissions`: whether an account has one of the
  module's own rights in the institution or in a unit (`allows()`), who has it (`holders()`), in which units
  (`units()`); another right is never held (fail closed); it has no write method. The host refuses at startup a bundle
  or a declaration of a right that is not the module's own, and an id outside its namespace. The host implements the
  port and the optional `PermissionRegistrar` next to `Registrar`, which is unchanged (an existing
  `Registrar` implementation stays valid; a module asks `instanceof PermissionRegistrar`); the test kit records them and fakes the port from
  `school-os/module-testkit` 2.1.0. `Actor` is unchanged.

## 2.0.0 (2026-11-27)

The first version of the API as its own package. It replaces the 1.x surface, which was a list of the host's own
classes (`Digiszter\Core\ModuleApi::STABLE`, the host's `provide` of `school-os/module-api` 1.2.0): a 1.x module
package does not install on a 2.x host.

- `Module` with `manifest()` (`Manifest`: the module's name and its own tables, by name) and `register(Registrar)`:
  one typed registration model for every module, built in or installed as a package.
- Registrations: `Menu\MainModule` and `Menu\Screen`, `Http\Route` (a PSR-15 request handler, the screen and rights it
  needs), `Job\Job` with `Job\JobHandler`, `Settings\Setting` (the shape of a key of the module's settings block),
  `Portal\StudentPortalModule` with `Portal\PortalHandler`, `Portal\Tile`, `Portal\PortalPage`, `Portal\Message` and
  `Portal\Visitor`, `Notification\Notification` (a staff notification's code and event in the users' notification
  settings).
- Ports, injected into the module's constructors by the host: `Data\Database` (the module's own tables),
  `Auth\Actor`, `School\Institution`, `Settings\Settings`, `Http\Page` (the staff application's page frame),
  `View\View` (in templates); and the PSR interfaces `Psr\Log\LoggerInterface` (the module's own log channel; the 1.x
  `Log::module()` call is gone), `Psr\Clock\ClockInterface`, `Psr\Http\Message\ResponseFactoryInterface` and
  `Psr\Http\Message\StreamFactoryInterface`.
- For a module with its own staff screens (the Alapítvány's conversion, T-031 2/8): `Auth\Role` with `Auth\RoleRule`
  (a menu screen given by a rule, `Menu\Screen::$role`), `Http\Route::action()` (one handler serving several routes,
  the request attribute `Route::ACTION`), `Http\Responses` (htmx fragments, toasts, events, the confirmation dialog
  `Http\Confirmation`, JSON, a spreadsheet download, the refusals), `Http\EarlyResponse` and `InvalidInput` (an answer
  or wrong input thrown from deep in a handler), `Http\Page::renderBody()` with the host's scripts (`Page::HTMX`,
  `Page::SPREADSHEET_DOWNLOAD`, `Page::SPREADSHEET_UPLOAD`), more `View\View` helpers (`icon`, `text`, `line`, `heading`,
  `userPicker`), `Directory\StaffDirectory` with `Directory\StaffMember`, `Notification\StaffNotifier` with
  `Notification\Letter` (and `Notification`'s role, link, mandatory flag and mail switch), `Settings\SettingsPage`,
  `Settings\FieldGroup`, `Settings\Field` and `Settings\EditableSettings` (settings the staff edit in the application),
  `Files\FileStore`, `Files\Uploads` with `Files\UploadedFile`, `Log\AuditLog`, `Data\AccountData` with
  `Data\AccountDataHandler` (what an account's deletion does to the module's tables), `Setup\Requirement` with
  `Setup\RequirementCheck` and `Setup\Status`, `Data\Database::table()` (the name of a manifest table in the SQL),
  `School\Institution::timeZone()` and `url()`.
- `Notification\DirectMailer` with `Notification\DirectMail` (`Registrar::directMail()`): a letter to an address without a
  user account (a parent, an applicant, an outside guest), from a template, queued in the caller's transaction, following
  the module's live mail switch; `Http\RequestInput`: the request's form fields or query string, read typed.
- For a module that existed before the API (the Szent Imre-nap's conversion, T-031 3/8):
  - `Manifest::$code`: the key the host stores the module's data under (settings, notification code and mail switch,
    direct mail kinds, booking source); the name by default, a converted module keeps its old code.
  - Order in the host's lists: `before` on `Job\Job`, `Notification\Notification`, `Notification\DirectMail`,
    `Notification\StudentChannel` and `Menu\PlacedScreen`; `Notification::$teachersOnly`.
  - `Menu\PlacedScreen` (`Registrar::placedScreen()`): a screen of the module in another main module's menu; the page
    at its address is framed under that main module.
  - `Directory\StudentDirectory` with `Directory\Student`: the school's students of the current school year, read-only.
  - `Directory\TeacherDirectory` with `Directory\Teacher`, and `Auth\Actor::teacherId()`: the teacher registry.
  - `Rooms\Rooms` with `Rooms\Room` and `View\View::roomPicker()`: the room registry and the host's room picker;
    `Registrar::roomNameReference()` and `Registrar::teacherReference()` with `Data\Reference`: the columns the host
    rewrites when a room or a teacher is renamed or merged.
  - `Rooms\RoomBookings` with `Rooms\Booking`, `Rooms\BookableRoom`, `Rooms\BookingLabel` and `Rooms\BookingSource`
    (`Registrar::bookingSource()`): the room bookings the module manages for its own items.
  - `Rooms\ReceptionVisitorSource` with `Rooms\ReceptionVisitor` (`Registrar::receptionVisitors()`): the reception's
    list of visitors.
  - `Calendar\CalendarSource` with `Calendar\CalendarEntry` (`Registrar::calendarSource()`) and
    `Calendar\CalendarInvalidation`: the module's entries in the staff members' calendars.
  - `Notification\StudentNotifier` with `Notification\StudentLetter`, `Notification\StudentChannel` and
    `Notification\StudentChannelRelevance` (`Registrar::studentChannel()`): letters and push notifications to students.
  - `Portal\OpeningNoticeSource` with `Portal\OpeningNotice` (`Registrar::openingNotice()`): the students' news letter
    when something of the module opens.
  - `Portal\DayItemSource` with `Portal\DayItem` (`Registrar::portalDayItems()`): the module's lines of a student's day
    on the student and the parent portal.
  - `Overview\HighlightSource` with `Overview\Highlight` and `Overview\HighlightButton` (`Registrar::overviewHighlight()`),
    `Overview\HomeroomSectionSource` (`Registrar::homeroomSection()`), `Overview\LiveSlideSource` with
    `Overview\Programme`, `Overview\ProgrammeSlot` and `Overview\ProgrammeItem` (`Registrar::liveSlide()`): the module
    on the staff overview, the homeroom teacher's class page and the school's displays.
  - `Data\StudentData` (`Registrar::studentData()`): the module's tables with students' rows, deleted and listed with
    the student's data.
  - `Documents\Pdf` and `Http\Responses::pdf()`: a PDF of the module's HTML document, opened in the browser;
    `View\Templates`: a module template rendered outside a response.
  - `Settings\Field::date()`, `time()`, `grades()` and `choice()` (with `Settings\ChoiceOptions`), `Settings\TimedSwitch`
    (`Registrar::timedSwitch()`) with the `Settings\TimedSwitches` port, `Settings\SettingsPageHooks`
    (`SettingsPage::$hooks`: locked fields, the work after a save), `Settings\EditableSettings::stored()`, `set()`,
    `claim()` and `remove()` (the module's own state in its settings store); reading a key no field registers gives
    its stored value or `''`, saving one throws.
  - `Data\Database::backup()`: the module's tables saved into a backup file of the installation (before the module
    empties them).
  - `Notification\StudentLetter::$values` (its body is a template filled by the host, as a `Letter`'s, the `{school.…}` placeholders too); a
    `Notification\Notification` link may carry a query string.
  - `Menu\MainModule::$home`: the screen the menu item leads to, when not the first.
  - `Auth\Role::$teachersOnly`: a teachers' role, its rule asked only for a staff member paired with a teacher.
  - `Notification\StaffNotifier::toTestAddress()`: a sample of a notification to the module's test address.
  - A `Calendar\CalendarEntry` key may contain hyphens (a moved module keeps its synced events' ids).
  - `School\Institution::appUrl()`: the address of another app of the installation (the student portal, a kiosk).
- Declarative kiosks, the module's own icons and its student portal modules (T-031 4/8):
  - `Kiosk\Kiosk` (`Registrar::kiosk()`): a public site of the module's own host name, served by the host's common
    kiosk entry point (the web server names it, no PHP of the module in a web root). It gathers what were separate
    lists: its routes (PSR-15 handlers, `/api/…` calls counted in the portal usage statistics), its host name key,
    mail sender, session cookie, statistics surface (`Kiosk\KioskUsers` with `Kiosk\KioskUser`) and log source.
  - `Kiosk\CodeLogin` with `Kiosk\CodeRequest` and `Kiosk\CodeCheck`: the e-mail code login of a kiosk's visitors.
  - `Notification\DirectMailer::send()`: a letter sent after the response (a login code), not queued.
  - `Portal\VisitorSession`: the student portal visitor's session marks and address; `Portal\Visitor::$greetingName`,
    `$classCode`, `$classLabel`, `$grade`; `Portal\Tile::$progress`, `$progressLabel`, `$deadline`, `$lines`;
    `Portal\Message::$anchor` and `$input` (the place on the page and the form's values after an error);
    `Registrar::portalStylesheet()`: a stylesheet of the module's portal pages.
  - `School\Institution::logoUrl()` and `tabIconUrl()`: the school's logo and tab icon for a kiosk page.
  - `Menu\MainModule::ICON` and `Menu\Screen::ICON`: an icon is a Bootstrap Icons name (`bi-…`) or the module's own
    (`<module>-<file>`, the SVG file `icons/<file>.svg` of its static files, built into its sprite by the host).
- For a module that shows things on the school's screens (the InfoTV's conversion, T-031 5/8):
  - `Overview\LiveSlides`: the switched-on modules' live slide sources, by their keys, for the module that shows them.
  - `School\SchoolNetwork`: whether a request comes from inside the school's network (a kiosk page for the school's
    own screens).
  - `School\Institution::website()`: the school's public website.
  - `Settings\Setting::formerly()`: the key of a former integration block the value was kept in before the module had
    its own key; the host reads it from there while the module's key is missing.
  - `Kiosk\Kiosk::$usage` may be empty: an unattended display nobody operates, not in the usage statistics (no API,
    no code login).
- For the modules of the parents and of the room booking (the Könyvfelajánlás's and the Szeretetszolgálat's conversion,
  T-031 6/8):
  - `Directory\ParentDirectory` with `Directory\Guardian`: the school's parent registry, read-only (a parent by id or
    by the e-mail address of a child's parent in some grades, the parents of students, the children of parents).
  - `Registrar::parentReference()` and `parentDeleteBlocker()` (`Data\ParentDeleteBlocker`): a manifest column that
    holds a parent's id follows a merge of the registry, and a table whose row keeps the parent from being deleted.
  - `Kiosk\Kiosk::$parents` and `$grades`: a kiosk of the registry's parents (its code login's subject is the parent's
    id), the statistics name them, those of children in the grades.
  - `Notification\Notification::$addressSetting` with `Notification\StaffNotifier::notifyAddressee()`: a notification to
    the address of a setting of the module (an account's address by its channels, any other address by e-mail).
  - `Notification\Letter::$tables` (`Notification\LetterTable`): a table in a letter's body, in a placeholder's place.
  - `View\View::template()`: a text template of the module's settings as HTML, the values filled in escaped (a kiosk's
    editable text on its page).
  - `Rooms\ItemBookings` with `Rooms\BookingPlan`, `Rooms\BookingOutcome`, `Rooms\ItemBooking`, `Rooms\ItemRequest` and
    `Rooms\RoomAvailability`: the room bookings and room requests of the module's own items (a booking or a series, the
    room's availability, the bookings a room's owner attached, the participants' change); `Rooms\RoomRequestSource`
    (`Registrar::roomRequestSource()`): a fulfilled or closed room request's outcome back to the item.
  - `Rooms\BookingParticipantSource` with `Rooms\ParticipantChoice` (`Registrar::bookingParticipants()`): a kind of a
    room booking's participants (the students of one of the module's items); `Rooms\BookingLink`
    (`Registrar::bookingLink()`): a room's owner ties a booking to an item in the booking form.
  - `Rooms\BookingSource` may name neither where its bookings are managed nor its item's noun: the room booking then
    edits them as its own (one of the two alone is refused); `Rooms\BookableRoom::$approval` and `$bookable`;
    `Registrar::roomIdReference()`: a column holding a room's registry id.
  - `Calendar\SchoolCalendar` with `Calendar\Schedule` and `Calendar\Recurrence`: the school days and a recurring item's
    occurrences by the school's rules (A/B weeks, the n-th weekday of the month, the room booking's series rules).
  - `Data\Seats`: the free seats of an item in a manifest table, taken and given back atomically, and the student's
    sign-up lock (the Szent Imre-nap uses it too).
  - `Directory\NameMatcher`: a typed person name matched to people by the installation's name key;
    `Directory\Student::$email` and `Directory\Teacher::$email`.
  - `Auth\AccessSource` with `Auth\AccessEntry` (`Registrar::accessSource()`): the roles the module's data gives staff
    accounts, in the host's user list; `Notification\StaffNotifier::subscribe()`: an account's notifications of the
    code switched on (on getting such a role).
  - `Overview\DaySectionSource` with `Overview\DaySection` (`Registrar::overviewDaySection()`) and
    `Overview\UpcomingSource` with `Overview\UpcomingItem` (`Registrar::overviewUpcoming()`): the module on the staff
    overview's day cards and in its upcoming list.
  - `Http\Flash`: a message for the user's next page after a redirect; `View\View::locationPicker()` with
    `View\LocationPicker`: the host's place picker of an item (a school room, a room request, elsewhere).
  - `Settings\Field::limit()` (an upper limit with a switch) and `multiple()` (several options);
    `Settings\ChoiceOptions::options()` may give int keys (`array<array-key,string>`, as `Field::$options`).
  - `Notification\StudentLetter::$alwaysMail`: a circular letter goes by e-mail even to a student who asked for push.
  - `Portal\PersonalDayItemSource`: a source of the student's own plans, shown on a day the students are not in too;
    `Portal\VisitorSession::query()`: a query parameter of the portal page's request (its filters).
- For the office's exam and open day modules (the Központi írásbeli's and the Nyitott iskola's conversion, T-031 7/8):
  - `Kiosk\KioskSession`: a kiosk visitor's session (the module's values, the form token, a new session id, the
    visitor's address) for a kiosk of server-rendered pages and posted forms; `Kiosk\LoginBrake`: the brakes of a
    kiosk's own login (an id and a birth date) per network address and per subject; `Kiosk\KioskActivity`: the usage
    statistics of a kiosk's pages (the host records only the calls of its JSON API by itself).
  - `Kiosk\Kiosk::$anonymous`, `$countNote` and `$possibleUsers` (`Kiosk\KioskUserIds`): a kiosk whose users have no
    account is counted in the statistics, never named, with who could have logged in.
  - `Data\YearEndStep` (`Registrar::yearEndStep()`): the module's own step of the school year's rollover.
  - `Data\Database::purgeBackups()`: the module's own old backups deleted.
  - `School\Institution::officeEmail()`: the school office's address.
  - `Directory\TeacherDirectory::teachersOfSubject()`: a subject's teachers.
  - `Rooms\RoomBookings::detach()` (a begun booking kept as the room's past) and `book()`'s `$takeOverImported`;
    `Rooms\Room::$id` and `$number`.
  - `Settings\SettingsPage`: its screen may be one placed in a main module of the host.
  - `Data\StudentData::$seats` (`Data\StudentSeats`): a student's deleted rows give back the seats they held.
  - `Settings\Field::follows()`: the second field of a from–to pair moves with the first.
- The close of the conversions (T-031 8/8):
  - `Portal\ParentPortalModule` with `Portal\ParentPortalHandler`, `Portal\ParentVisitor` and `Portal\Child`
    (`Registrar::parentPortalModule()`): the module's tile and page on the parent portal, its actions posted there. A
    new method of `Registrar`, which only the host implements.
  - A module package's tables come from its own migrations (`database/migrations/`, run by the host's
    `bin/migrate.php`); its `database/schema/` is no longer read (a host rule, no change of the surface).
