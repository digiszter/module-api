<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Calendar;

/**
 * A series' rule as the room booking repeats it ({@see SchoolCalendar::recurrence()}, a {@see \SchoolOs\ModuleApi\Rooms\BookingPlan}'s):
 * weekly on its weekdays (1 = Monday … 7 = Sunday), on every week or on the A or B weeks only, or monthly on the n-th
 * (5: the last) weekday of the month; its text as the room booking describes it („minden A heti kedden”). A module keeps
 * it as it is (the host reads it back), and compares two by {@see toArray()}.
 */
final readonly class Recurrence
{
    /** The weeks of a weekly rule: every week, the A weeks only, the B weeks only. */
    public const WEEKS = ['' => 'Minden hét', 'A' => 'A hét', 'B' => 'B hét'];

    /** @param list<int> $weekdays */
    public function __construct(
        public string $frequency,
        public array $weekdays,
        public ?int $monthWeek,
        public bool $breaks,
        public string $week,
        public string $description,
    ) {
    }

    /** Whether it runs on the A or the B weeks only. */
    public function isWeekBound(): bool
    {
        return $this->week !== '';
    }

    /** A week given in a form or a sheet: 'A' or 'B', anything else every week (''). */
    public static function cleanWeek(mixed $week): string
    {
        return in_array($week, ['A', 'B'], true) ? $week : '';
    }

    /** @return array{frequency:string,weekdays:list<int>,monthWeek:?int,breaks:bool,week:string} */
    public function toArray(): array
    {
        return ['frequency' => $this->frequency, 'weekdays' => $this->weekdays, 'monthWeek' => $this->monthWeek, 'breaks' => $this->breaks, 'week' => $this->week];
    }
}
