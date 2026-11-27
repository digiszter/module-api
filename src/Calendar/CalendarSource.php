<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Calendar;

use DateTimeImmutable;

/**
 * A source of the staff members' calendars ({@see \SchoolOs\ModuleApi\Registrar::calendarSource()}): the module's entries
 * on a teacher's day. When they change, the module says so ({@see CalendarInvalidation}).
 */
interface CalendarSource
{
    /** The source's name (lower-case letters and digits; part of the synced events' ids). */
    public function name(): string;

    /**
     * The entries of the teacher's day (the teacher's registry id, {@see \SchoolOs\ModuleApi\Directory\Teacher}).
     *
     * @return list<CalendarEntry>
     */
    public function entries(string $teacherId, DateTimeImmutable $day): array;
}
