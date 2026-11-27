<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

use DateTimeImmutable;

/**
 * The module's section on the day cards of the staff overview („Ma”, „Holnap”): what is for the user that day but is no
 * timetable entry and not among the upcoming ones ({@see \SchoolOs\ModuleApi\Registrar::overviewDaySection()}).
 */
interface DaySectionSource
{
    /**
     * The day's section, or null when there is nothing to say.
     *
     * @param string $teacherId the user's teacher id ('' when the account is paired with no teacher)
     * @param bool $first whether it is the first day card (state-like lines go there, once)
     */
    public function daySection(int $accountId, string $teacherId, DateTimeImmutable $day, bool $first): ?DaySection;
}
