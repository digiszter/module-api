<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Job;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A scheduled job: its name (lower-case letters, digits and -, unique in the installation; start it with the module's
 * name), a five-field cron expression, a description for the job list and its handler. A data lifecycle job (it keeps a
 * retention deadline) runs while the module is switched off too. `$before`: the job it is listed before in the host's job
 * list ('': at the end). `$policy`: how the host supervises it ({@see JobPolicy}; null: its defaults, which fit a repeatable job).
 */
final readonly class Job
{
    /**
     * @param class-string<JobHandler> $handler
     */
    public function __construct(
        public string $name,
        public string $cron,
        public string $description,
        public string $handler,
        public bool $dataLifecycle = false,
        public string $before = '',
        public ?JobPolicy $policy = null,
    ) {
        if (preg_match('/^[a-z0-9-]{1,60}$/', $name) !== 1) {
            throw new InvalidRegistration("A job name is lower-case letters, digits and -: $name");
        }
        if (count(preg_split('/\s+/', trim($cron)) ?: []) !== 5) {
            throw new InvalidRegistration("The job $name needs a five-field cron expression: $cron");
        }
        if (trim($description) === '') {
            throw new InvalidRegistration("The job $name has no description");
        }
    }
}
