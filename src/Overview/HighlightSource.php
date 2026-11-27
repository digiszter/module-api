<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

use DateTimeImmutable;

/** A card of the module at the top of the staff members' overview ({@see \SchoolOs\ModuleApi\Registrar::overviewHighlight()}). */
interface HighlightSource
{
    /** The card of the staff member (the account's id; the teacher's registry id or ''), or null: nothing to show. */
    public function highlight(int $accountId, string $teacherId, DateTimeImmutable $today): ?Highlight;
}
