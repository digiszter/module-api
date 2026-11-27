<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Job;

/** What a scheduled job does ({@see Job}). Built by the host for each run; it runs without a logged-in user. */
interface JobHandler
{
    /**
     * One run at the scheduled moment.
     *
     * @return ?string a short line for the job log (what it did), or null when there was nothing to do
     */
    public function run(\DateTimeImmutable $now): ?string;
}
