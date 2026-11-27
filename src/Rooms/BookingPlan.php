<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

use SchoolOs\ModuleApi\Calendar\Recurrence;

/**
 * The time of an item's room booking or room request ({@see ItemBookings}): its first day (`Y-m-d`), its start and end
 * (`HH:MM`), the booking's title and note, and for a series the rule ({@see \SchoolOs\ModuleApi\Calendar\SchoolCalendar::recurrence()})
 * with its last day (`$until`: '' runs to the end of the school year; null: a single day) and, for a room request, the
 * weekdays it repeats on (1 = Monday … 7 = Sunday).
 */
final readonly class BookingPlan
{
    /** @param list<int> $weekdays */
    public function __construct(
        public string $day,
        public string $start,
        public string $end,
        public string $title,
        public string $note,
        public ?Recurrence $rule = null,
        public ?string $until = null,
        public array $weekdays = [],
    ) {
    }
}
