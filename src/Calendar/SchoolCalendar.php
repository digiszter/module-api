<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Calendar;

use DateTimeImmutable;

/**
 * The school's calendar (port) for a module's recurring items ({@see Schedule}): its school days, and the occurrences of
 * an item by the school's rules — a weekly rule on the A/B weeks of the school year, a monthly one from its first day
 * („minden hónap 2. keddjén”), the room booking's series rules ({@see Recurrence}). The days are in the school's zone.
 */
interface SchoolCalendar
{
    /** Whether the day is a school day with a timetable. */
    public function isSchoolDay(DateTimeImmutable $day): bool;

    /**
     * The item's series rule: weekly (its weekdays and week), monthly (from the first day of its period); null when it
     * repeats by no exact rule (one day, „by arrangement”, no weekdays or first day; every second month neither).
     */
    public function recurrence(Schedule $schedule): ?Recurrence;

    /** The monthly rule from a first day (the n-th such weekday of the month). */
    public function monthly(DateTimeImmutable $first): Recurrence;

    /**
     * Whether the item takes place on the day, regardless of the school year's order: its own day, or by its rule within
     * its period (one on the A or B weeks only by the school's A/B weeks).
     */
    public function matches(Schedule $schedule, DateTimeImmutable $day): bool;

    /**
     * The item's next day that has not started yet at `$now` (its start on the day), searched from its first day (its own
     * day or the start of its period) or today. The A/B weeks are not read: an item on the A or the B weeks only has none.
     * Null when there is none in the next 402 days.
     */
    public function next(Schedule $schedule, DateTimeImmutable $now): ?DateTimeImmutable;
}
