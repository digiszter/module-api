<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

use DateTimeImmutable;

/** The module's lines in the staff overview's „A következő két hétben” list ({@see \SchoolOs\ModuleApi\Registrar::overviewUpcoming()}). */
interface UpcomingSource
{
    /**
     * The lines starting on the days from `$from` to `$to` (both included).
     *
     * @param string $teacherId the user's teacher id ('' when the account is paired with no teacher)
     * @return list<UpcomingItem>
     */
    public function upcoming(int $accountId, string $teacherId, DateTimeImmutable $from, DateTimeImmutable $to): array;
}
