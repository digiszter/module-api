<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalCalendar;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * What changed in a calendar after a cursor ({@see CalendarProvider::changes()}): the events changed, new or deleted (a
 * deleted one {@see CalendarEvent::CANCELLED}, maybe with its id only filled in), managed and foreign alike, and the
 * cursor to ask with next time (opaque to the host, at most 1024 printable ASCII characters).
 */
final readonly class CalendarChanges
{
    /** @var list<CalendarEvent> */
    public array $events;

    /** @param array<mixed> $events a list of stored {@see CalendarEvent}s */
    public function __construct(array $events, public string $cursor)
    {
        $list = [];
        foreach ($events as $event) {
            if (!$event instanceof CalendarEvent || $event->id === null) {
                throw new InvalidInput('A változások tárolt (azonosítós) CalendarEventek.');
            }
            $list[] = $event;
        }
        if (preg_match('/^[\x21-\x7E]{1,1024}$/', $cursor) !== 1) {
            throw new InvalidInput('A kurzor 1–1024 nyomtatható ASCII-karakter.');
        }
        $this->events = $list;
    }
}
