<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalCalendar;

/**
 * The optional capability {@see CalendarProvider::BOUND} of `core.calendar` 1.1: the events the host bound to its own
 * records itself, by their ids (an event made in the calendar and taken over by an import: a booking now kept by the
 * host, while the event stays the calendar's, with what people added there). The host names every such event; the
 * provider reads and writes only the one named, and every other rule of {@see CalendarProvider} holds: a write outside
 * the calendars the installation allows is refused before any request (`FORBIDDEN`), a moved event is `GONE`, a call
 * without an answer is an {@see \SchoolOs\ModuleApi\Integration\OutboundFailure}. A provider implementing it implements
 * {@see CalendarProvider} too, and declares the capability.
 */
interface BoundEvents
{
    /**
     * The event at the id as it is stored: a cancelled one too, a moved one {@see CalendarEvent::MOVED}, an occurrence of a
     * series naming the series and its original start (also when the calendar keeps no more of it); null: none.
     *
     * @throws CalendarRefusal|\SchoolOs\ModuleApi\Integration\OutboundFailure
     */
    public function bound(CalendarRef $calendar, string $id): ?CalendarEvent;

    /**
     * Writes the given fields ({@see CalendarEvent::FIELDS}) of the event at its id, and the host's properties given (the
     * others stay); a cancelled one lives again. Its owner and key, if any, are kept. With {@see CalendarProvider::VERSIONS}
     * and a version given, conditional on it (`CONFLICT`). An invitation or a cancellation goes out only with
     * {@see CalendarProvider::NOTIFY} and `$notify`. Gives it back as stored.
     *
     * @param list<string> $fields
     * @throws CalendarRefusal|\SchoolOs\ModuleApi\Integration\OutboundFailure
     */
    public function writeBound(CalendarRef $calendar, CalendarEvent $event, array $fields, bool $notify): CalendarEvent;

    /**
     * Deletes the event at its id, without notifying anyone. An event already gone is no fault.
     *
     * @throws CalendarRefusal|\SchoolOs\ModuleApi\Integration\OutboundFailure
     */
    public function deleteBound(CalendarRef $calendar, CalendarEvent $event): void;

    /**
     * Every occurrence of a recurring series as stored, the cancelled ones too (what is left of a series whose rule was
     * cut, or a count of occurrences used up); none: [].
     *
     * @return list<CalendarEvent>
     * @throws CalendarRefusal|\SchoolOs\ModuleApi\Integration\OutboundFailure
     */
    public function occurrences(CalendarRef $calendar, string $seriesId): array;
}
