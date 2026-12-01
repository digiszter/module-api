<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests\Fixture;

use DateTimeImmutable;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarChanges;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarEvent;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarProvider;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarRef;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarRefusal;

/** A vendor's in-process adapter of `core.calendar` (the tests' sample): an empty calendar that stores nothing. */
final class SampleCalendarProvider implements CalendarProvider
{
    public function managed(CalendarRef $calendar, string $owner, DateTimeImmutable $from, DateTimeImmutable $to): array
    {
        return [];
    }

    public function events(CalendarRef $calendar, DateTimeImmutable $from, DateTimeImmutable $to): array
    {
        return [];
    }

    public function find(CalendarRef $calendar, string $owner, string $key): ?CalendarEvent
    {
        return null;
    }

    public function create(CalendarRef $calendar, CalendarEvent $event, bool $notify): CalendarEvent
    {
        return $event->with(['id' => 'sample-1']);
    }

    public function update(CalendarRef $calendar, CalendarEvent $event, array $fields, bool $notify): CalendarEvent
    {
        throw new CalendarRefusal(CalendarRefusal::GONE);
    }

    public function delete(CalendarRef $calendar, CalendarEvent $event): void
    {
    }

    public function changes(CalendarRef $calendar, ?string $cursor, DateTimeImmutable $from): CalendarChanges
    {
        throw new CalendarRefusal(CalendarRefusal::UNSUPPORTED);
    }

    public function series(CalendarRef $calendar, string $seriesId): ?CalendarEvent
    {
        throw new CalendarRefusal(CalendarRefusal::UNSUPPORTED);
    }
}
