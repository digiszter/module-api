<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * A source of a student's own, sure plans on the portal's day ({@see DayItemSource}; a lesson outside the school the
 * student is booked for): its line also brings into the day view a day the students are not in (a weekend, a holiday).
 * The lines of the other sources show only on the days already shown.
 */
interface PersonalDayItemSource extends DayItemSource
{
}
