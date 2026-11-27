<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

/** Whether a module's student channel concerns a student now ({@see StudentChannel}). */
interface StudentChannelRelevance
{
    /** The student (the id and the grade of the current school year, 0: none). */
    public function relevant(string $studentId, int $grade): bool;
}
