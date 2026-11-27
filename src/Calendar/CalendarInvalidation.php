<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Calendar;

/**
 * Tells the host that what the module's calendar source gives ({@see CalendarSource}) changed on some days: the host
 * syncs those days of every staff member's calendar again, after the request.
 */
interface CalendarInvalidation
{
    /**
     * The days (`Y-m-d`) whose entries changed for anyone ('' entries are skipped).
     *
     * @param list<string> $days
     */
    public function changed(array $days): void;
}
