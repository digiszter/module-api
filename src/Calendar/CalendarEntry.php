<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Calendar;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * An entry of a staff member's day in the school calendar ({@see CalendarSource}): its key (lower-case letters, digits
 * and hyphens, unique within the source and the day; the synced event's id comes from it), its title, its time
 * (`HH:MM`, Budapest time), its place and description, whether it stands out ({@see $highlighted}, a strong colour) and
 * whether it leaves the time free.
 */
final readonly class CalendarEntry
{
    public function __construct(
        public string $key,
        public string $title,
        public string $start,
        public string $end,
        public string $place = '',
        public string $description = '',
        public bool $highlighted = false,
        public bool $free = false,
    ) {
        if (preg_match('/^[a-z0-9][a-z0-9-]{0,39}$/', $key) !== 1) {
            throw new InvalidRegistration("A calendar entry's key is lower-case letters, digits and hyphens: $key");
        }
        foreach ([$start, $end] as $time) {
            if (preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time) !== 1) {
                throw new InvalidRegistration("A calendar entry's time is HH:MM: $time");
            }
        }
    }
}
