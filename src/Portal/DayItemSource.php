<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

use DateTimeImmutable;

/**
 * The module's lines of a student's day on the portal ({@see \SchoolOs\ModuleApi\Registrar::portalDayItems()}). The
 * parents' portal shows the same day of their child: then the calls to act (a sign-up that is missing) are left out.
 */
interface DayItemSource
{
    /**
     * The lines of the student (the id, the class code `10a`) on the day.
     *
     * @return list<DayItem>
     */
    public function items(string $studentId, string $classCode, DateTimeImmutable $day, bool $forParents): array;
}
