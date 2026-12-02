<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalCalendar;

use DateTimeImmutable;

/**
 * The port of the core function `core.calendar` (D-24, #1941): an outside calendar system the school writes its own
 * events into (a teacher's day, a booking label's calendar, the porter's calendar) and reads back, vendor-neutral. The
 * host owns the business decisions (what a booking is, who may book, what goes where); the provider only stores and
 * returns events. In-process only: a module's adapter (`Registrar::integrationAdapter()` with this function's id and
 * version), bound per use case by the installation (`adapters.core.calendar.<instance>`). The rules:
 * docs/sos/CALENDAR.md.
 *
 * Managed and foreign events. An event the host wrote carries its owner (the host's use case, e.g. `porta`) and its key
 * (the host's stable id of it), which the provider stores with it and gives back; every other event is foreign. The
 * provider's duties:
 * - it lists, updates and deletes the managed events of the owner asked only, and refuses ({@see CalendarRefusal::FORBIDDEN})
 *   an update or a delete of an event of another owner or of a foreign one; it never deletes a foreign event;
 * - {@see create()} is idempotent per calendar, owner and key: an event of the key already there (cancelled too) is
 *   revived and written, never a second one, and then it sends no invitation again;
 * - an invitation or a cancellation goes out only with {@see NOTIFY} and `$notify`; without it the provider sends none;
 * - a time is kept as given: a date for an all-day event, the wall time with its time zone for a timed one
 *   ({@see EventTime}), never shifted to UTC;
 * - a write outside the calendars its installation allows is refused before any request (`FORBIDDEN`);
 * - with {@see VERSIONS} every event has a version and an update or a delete is conditional on the one given
 *   (`CONFLICT` if it changed meanwhile); without it the version is null;
 * - a managed event moved to another calendar is found {@see CalendarEvent::MOVED}, and a write to it is `GONE`;
 * - a call that got no answer is an {@see \SchoolOs\ModuleApi\Integration\OutboundFailure}: `transient` (nothing
 *   happened), `permanent`, or `uncertain` (it may have happened: the host reads it back before anything else);
 * - a call of a capability it does not offer is {@see CalendarRefusal::UNSUPPORTED}.
 *
 * The one exception is the capability {@see BOUND} (1.1): the events the host bound by their ids ({@see BoundEvents}).
 */
interface CalendarProvider
{
    /** The function's id. */
    public const FUNCTION = 'core.calendar';

    /** The contract's version: what can break an adapter is a new major. */
    public const VERSION = '1.1';

    /** The optional capability: a person's own calendar ({@see CalendarRef::personal()}), written in their name. */
    public const PERSONAL = 'personal';

    /** The optional capability: an event's guests ({@see CalendarEvent::$attendees}) are stored and given back. */
    public const ATTENDEES = 'attendees';

    /** The optional capability: the provider sends the guests' invitations and cancellations when asked. */
    public const NOTIFY = 'notify';

    /** The optional capability: an event's version, and conditional updates and deletes. */
    public const VERSIONS = 'versions';

    /** The optional capability: the changes of a calendar after a cursor ({@see changes()}). */
    public const CHANGES = 'changes';

    /** The optional capability: a recurring series read as one event with its rule ({@see series()}). */
    public const SERIES = 'series';

    /** The optional capability (1.1): the events the host bound by their ids, read and written as named ({@see BoundEvents}). */
    public const BOUND = 'bound';

    /** Every capability of the function, in this order. */
    public const CAPABILITIES = [self::PERSONAL, self::ATTENDEES, self::NOTIFY, self::VERSIONS, self::CHANGES, self::SERIES, self::BOUND];

    /**
     * The owner's live managed events touching `[$from, $to)`, a recurring one by its occurrences.
     *
     * @return list<CalendarEvent>
     */
    public function managed(CalendarRef $calendar, string $owner, DateTimeImmutable $from, DateTimeImmutable $to): array;

    /**
     * Every live event touching `[$from, $to)`, the foreign ones too (a recurring one by its occurrences): what the host
     * reads to take an event over (an import) or to see a clash. The host decides what happens with them.
     *
     * @return list<CalendarEvent>
     */
    public function events(CalendarRef $calendar, DateTimeImmutable $from, DateTimeImmutable $to): array;

    /** The owner's managed event of the key as it is stored, a cancelled or moved one too (null: none). */
    public function find(CalendarRef $calendar, string $owner, string $key): ?CalendarEvent;

    /**
     * Stores a managed event (its owner and key set, its id and version ignored) and gives it back with its id and
     * version. Idempotent per calendar, owner and key (see the class).
     *
     * @throws CalendarRefusal|\SchoolOs\ModuleApi\Integration\OutboundFailure
     */
    public function create(CalendarRef $calendar, CalendarEvent $event, bool $notify): CalendarEvent;

    /**
     * Writes the given fields ({@see CalendarEvent::FIELDS}) of a managed event found before (its id, owner, key and,
     * with {@see VERSIONS}, version), and its properties; the other fields stay as they are in the calendar (what people
     * added there survives). Gives it back as stored.
     *
     * @param list<string> $fields
     * @throws CalendarRefusal|\SchoolOs\ModuleApi\Integration\OutboundFailure
     */
    public function update(CalendarRef $calendar, CalendarEvent $event, array $fields, bool $notify): CalendarEvent;

    /**
     * Deletes a managed event found before (its id, owner, key, version), without notifying anyone. An event already
     * gone is no fault.
     *
     * @throws CalendarRefusal|\SchoolOs\ModuleApi\Integration\OutboundFailure
     */
    public function delete(CalendarRef $calendar, CalendarEvent $event): void;

    /**
     * With {@see CHANGES}: the events changed after the cursor (a deleted one {@see CalendarEvent::CANCELLED}), and the
     * cursor after them. Without a cursor: every live event from `$from` on, and the first cursor. An expired cursor is
     * {@see CalendarRefusal::CURSOR_EXPIRED}: the host starts again without one.
     *
     * @throws CalendarRefusal|\SchoolOs\ModuleApi\Integration\OutboundFailure
     */
    public function changes(CalendarRef $calendar, ?string $cursor, DateTimeImmutable $from): CalendarChanges;

    /**
     * With {@see SERIES}: a recurring series as one event, its rule and its removed occurrences in
     * {@see CalendarEvent::$recurrence} (null: no such series).
     *
     * @throws CalendarRefusal|\SchoolOs\ModuleApi\Integration\OutboundFailure
     */
    public function series(CalendarRef $calendar, string $seriesId): ?CalendarEvent;
}
