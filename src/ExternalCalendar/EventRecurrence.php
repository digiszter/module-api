<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalCalendar;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * A recurring series' rule as the calendar keeps it (read with the {@see CalendarProvider::SERIES} capability): the
 * RFC 5545 `RRULE` value (`FREQ=WEEKLY;BYDAY=TU;UNTIL=20270615T000000Z`) and the occurrences removed from it (their
 * original starts, `EXDATE`). The host writes single occurrences in 1.0; a series is what it reads from the calendar
 * (one somebody made there), and an occurrence of it names it ({@see CalendarEvent::$series}). The school's A/B weeks are
 * no rule of the calendar: they are never translated into one.
 */
final readonly class EventRecurrence
{
    /** @var list<EventTime> */
    public array $exceptions;

    /** @param array<mixed> $exceptions a list of {@see EventTime}s */
    public function __construct(public string $rule, array $exceptions = [])
    {
        if (strlen($rule) > 512 || preg_match('/^FREQ=(SECONDLY|MINUTELY|HOURLY|DAILY|WEEKLY|MONTHLY|YEARLY)(;[A-Z]+=[A-Za-z0-9,:+-]+)*$/', $rule) !== 1) {
            throw new InvalidInput('Az ismétlődés szabálya egy RFC 5545 RRULE-érték (FREQ=…;…), legfeljebb 512 karakter.');
        }
        $list = [];
        foreach ($exceptions as $exception) {
            if (!$exception instanceof EventTime) {
                throw new InvalidInput('Az ismétlődés kivételei EventTime-ok.');
            }
            $list[] = $exception;
        }
        $this->exceptions = $list;
    }

    /** @return array{rule:string,exceptions:list<array<string,string>>} */
    public function data(): array
    {
        return ['rule' => $this->rule, 'exceptions' => array_map(static fn (EventTime $time): array => $time->data(), $this->exceptions)];
    }
}
