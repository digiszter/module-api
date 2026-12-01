<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Job;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * How the host supervises a scheduled job ({@see Job}): its importance (`normal`: a failure or a missed run is a
 * warning, three failures in a row are critical; `critical`: critical at once), its maximum runtime in seconds (a run
 * still going after it is reported as overrunning; the host does not stop it), its late tolerance in seconds (a due
 * run that has not started by then is missed) and its retry rule when the database connection breaks under a run
 * (`rerun`: the job is repeatable and runs again once after the reconnect; `none`: its effect may be uncertain, so it
 * is never run again blindly, and its next due time decides).
 */
final readonly class JobPolicy
{
    public const NORMAL = 'normal';
    public const CRITICAL = 'critical';
    public const RERUN = 'rerun';
    public const NONE = 'none';

    public function __construct(
        public string $importance = self::NORMAL,
        public int $maxRuntimeSeconds = 900,
        public int $lateToleranceSeconds = 300,
        public string $retry = self::RERUN,
    ) {
        if (!in_array($importance, [self::NORMAL, self::CRITICAL], true)) {
            throw new InvalidRegistration("A job's importance is normal or critical: $importance");
        }
        if ($maxRuntimeSeconds < 60 || $maxRuntimeSeconds > 86400) {
            throw new InvalidRegistration("A job's max runtime is 60 to 86400 seconds");
        }
        if ($lateToleranceSeconds < 120 || $lateToleranceSeconds > 86400) {
            throw new InvalidRegistration("A job's late tolerance is 120 to 86400 seconds");
        }
        if (!in_array($retry, [self::RERUN, self::NONE], true)) {
            throw new InvalidRegistration("A job's retry is rerun or none: $retry");
        }
    }
}
