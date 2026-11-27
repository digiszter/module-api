<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Calendar;

/**
 * When a recurring item of the module (an activity …) takes place, as the school calendar reads it ({@see SchoolCalendar}):
 * its frequency (one of the constants, or any other text: then it has no rule), its weekdays (a bit mask: Monday = 1 …
 * Sunday = 64), the week it is on (`''` every week, `'A'`, `'B'`: the school's A/B weeks), its one day, the first and
 * the last day of its period (`Y-m-d`, '' when not given) and its start (`HH:MM`, '' when not given).
 */
final readonly class Schedule
{
    public const WEEKLY = 'hetente';
    public const MONTHLY = 'havonta';
    public const BIMONTHLY = 'kethavonta';

    public function __construct(
        public string $frequency,
        public int $weekdays = 0,
        public string $week = '',
        public string $day = '',
        public string $periodStart = '',
        public string $periodEnd = '',
        public string $start = '',
    ) {
    }
}
