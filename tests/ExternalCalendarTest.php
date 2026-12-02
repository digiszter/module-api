<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

use PHPUnit\Framework\TestCase;
use SchoolOs\ModuleApi\ExternalCalendar\Attendee;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarChanges;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarEvent;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarProvider;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarRef;
use SchoolOs\ModuleApi\ExternalCalendar\CalendarRefusal;
use SchoolOs\ModuleApi\ExternalCalendar\EventRecurrence;
use SchoolOs\ModuleApi\ExternalCalendar\EventTime;
use SchoolOs\ModuleApi\Integration\Compatibility;
use SchoolOs\ModuleApi\Integration\IntegrationAdapter;
use SchoolOs\ModuleApi\Integration\IntegrationFunction;
use SchoolOs\ModuleApi\InvalidInput;
use SchoolOs\ModuleApi\Tests\Fixture\SampleCalendarProvider;

/**
 * The port of `core.calendar` and its value objects, without a host: what an adapter package builds.
 *
 * @phpstan-import-type EventChanges from CalendarEvent
 */
final class ExternalCalendarTest extends TestCase
{
    public function testEveryCapabilityIsOptional(): void
    {
        $function = new IntegrationFunction(CalendarProvider::FUNCTION, CalendarProvider::VERSION, CalendarProvider::class, CalendarProvider::CAPABILITIES);
        $adapter = new IntegrationAdapter('sample_vendor.calendar', CalendarProvider::FUNCTION, '1.0', SampleCalendarProvider::class, []);
        $this->assertSame([], Compatibility::problems($function, $adapter), 'a 1.0 adapter fits the 1.1 function');
        $this->assertSame(['personal', 'notify'], Compatibility::missing($adapter, [CalendarProvider::PERSONAL, CalendarProvider::NOTIFY]));
        $this->assertSame(['bound'], Compatibility::missing($adapter, [CalendarProvider::BOUND]), 'the bound events only with the 1.1 capability');
    }

    public function testTimesKeepTheirWallTimeAndZone(): void
    {
        $winter = EventTime::at('2026-03-27T08:00', 'Europe/Budapest');
        $summer = EventTime::at('2026-03-30T08:00', 'Europe/Budapest');
        $this->assertSame(['local' => '2026-03-27T08:00:00', 'zone' => 'Europe/Budapest'], $winter->data());
        $this->assertSame('+01:00', $winter->instant()->format('P'));
        $this->assertSame('+02:00', $summer->instant()->format('P'), 'after the change the same wall time, another offset');
        $this->assertSame('2026-10-25T00:30:00+00:00', EventTime::at('2026-10-25T02:30', 'Europe/Budapest')->instant()->setTimezone(new \DateTimeZone('UTC'))->format('c'),
            'an hour the zone repeats is its first pass (summer time)');
        $this->assertTrue(EventTime::of(new \DateTimeImmutable('2026-03-30T06:00:00Z'), 'Europe/Budapest')->equals($summer));
        $this->assertSame(['date' => '2026-03-29'], EventTime::allDay('2026-03-29')->data());
        $this->assertTrue(EventTime::allDay('2026-03-29')->isAllDay());
        $this->assertSame('2026-03-29T00:00:00+01:00', EventTime::allDay('2026-03-29')->instant('Europe/Budapest')->format('c'));
        foreach ([
            static fn () => EventTime::at('2026-03-29T02:30', 'Europe/Budapest'),
            static fn () => EventTime::at('2026-03-29 08:00', 'Europe/Budapest'),
            static fn () => EventTime::at('2026-03-29T08:00', 'CET+1'),
            static fn () => EventTime::at('2026-02-30T08:00', 'Europe/Budapest'),
            static fn () => EventTime::allDay('2026-3-29'),
        ] as $i => $invalid) {
            try {
                $invalid();
                $this->fail("time $i is refused");
            } catch (InvalidInput) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function testAnEventAndItsFields(): void
    {
        $event = $this->event(['attendees' => [new Attendee('B@example.org'), new Attendee('a@example.org', Attendee::ACCEPTED)],
            'properties' => ['zeta' => '1', 'alpha' => '2']]);
        $this->assertTrue($event->isManaged());
        $this->assertTrue($event->isLive());
        $this->assertSame(['alpha', 'zeta'], array_keys($event->properties), 'properties in name order');
        $this->assertSame(['a@example.org', 'b@example.org'], $event->field(CalendarEvent::ATTENDEES), 'guests compared by address, without case or order');
        $this->assertSame([], $event->differences($event->with(['description' => "Kapcsolattartó: Minta Tanár\r\n", 'version' => 'v9', 'id' => 'other'])),
            'a trailing line end and the provider\'s marks are no difference');
        $moved = $event->with(['start' => EventTime::at('2026-12-07T09:00', 'Europe/Budapest'), 'end' => EventTime::at('2026-12-07T10:00', 'Europe/Budapest'), 'tone' => CalendarEvent::MUTED]);
        $this->assertSame(['time', 'tone'], $event->differences($moved));
        $this->assertSame(['time'], $event->differences($moved, [CalendarEvent::TITLE, CalendarEvent::TIME]));
        $this->assertSame(['time'], $event->differences($event->with(['start' => EventTime::at('2026-12-07T07:00', 'UTC'), 'end' => EventTime::at('2026-12-07T08:00', 'UTC')])),
            'the same instant in another zone is another time: a provider gives a managed event back in the zone it was written with');
        $this->assertFalse($this->event(['owner' => null, 'key' => null])->isManaged());

        $data = $event->with(['id' => 'evt-1', 'series' => 'ser-1', 'originalStart' => EventTime::at('2026-12-07T08:00', 'Europe/Budapest'),
            'recurrence' => new EventRecurrence('FREQ=WEEKLY;BYDAY=MO', [EventTime::allDay('2026-12-21')])])->data();
        $this->assertSame(['id', 'owner', 'key', 'status', 'title', 'start', 'end', 'location', 'description', 'busy', 'attendees', 'properties', 'series', 'original_start', 'recurrence'], array_keys($data));
        $this->assertSame(['rule' => 'FREQ=WEEKLY;BYDAY=MO', 'exceptions' => [['date' => '2026-12-21']]], $data['recurrence']);
        $this->assertSame([['email' => 'b@example.org'], ['email' => 'a@example.org', 'response' => 'accepted']], $data['attendees']);
    }

    public function testInvalidEventsAreRefused(): void
    {
        $day = EventTime::allDay('2026-12-07');
        $cases = [
            'the end before the start' => ['end' => EventTime::at('2026-12-07T07:00', 'Europe/Budapest')],
            'an all-day start with a timed end' => ['start' => $day],
            'a control character in the title' => ['title' => "a\x07b"],
            'a line in the title' => ['title' => "a\nb"],
            'an owner without a key' => ['key' => null],
            'an owner of upper case' => ['owner' => 'Porta'],
            'an unknown tone' => ['tone' => 'red'],
            'an unknown status' => ['status' => 'tentative'],
            'a guest twice' => ['attendees' => [new Attendee('a@example.org'), new Attendee('A@example.org')]],
            'a property name of upper case' => ['properties' => ['Hash' => 'x']],
            'eleven properties' => ['properties' => array_fill_keys(range('a', 'k'), 'x')],
            'an id with a space' => ['id' => 'a b'],
            'a series without its original start' => ['series' => 'ser-1'],
            'not UTF-8' => ['location' => "\xC3"],
        ];
        foreach ($cases as $case => $changes) {
            try {
                $this->event($changes);
                $this->fail($case);
            } catch (InvalidInput) {
                $this->addToAssertionCount(1);
            }
        }
        $this->expectException(InvalidInput::class);
        $this->event()->with(['colour' => 'red']);
    }

    public function testCalendarsGuestsRulesChangesAndRefusals(): void
    {
        $this->assertSame('personal:teacher@example.org', CalendarRef::personal(' Teacher@Example.org ')->key());
        $this->assertTrue(CalendarRef::shared('abc123@group.example.org')->equals(CalendarRef::shared('abc123@group.example.org')));
        $this->assertFalse(CalendarRef::shared('teacher@example.org')->equals(CalendarRef::personal('teacher@example.org')), 'a person\'s own calendar is another one');
        $changes = new CalendarChanges([$this->event(['id' => 'evt-1', 'status' => CalendarEvent::CANCELLED])], 'cursor-2');
        $this->assertSame('cursor-2', $changes->cursor);
        $this->assertSame('conflict', (new CalendarRefusal(CalendarRefusal::CONFLICT))->getMessage());
        $this->assertSame('gone: moved', (new CalendarRefusal(CalendarRefusal::GONE, 'moved'))->getMessage());
        foreach ([
            static fn () => CalendarRef::personal('nobody'),
            static fn () => CalendarRef::shared('a calendar'),
            static fn () => new Attendee('a@example.org', 'maybe'),
            static fn () => new EventRecurrence('RRULE:FREQ=WEEKLY'),
            fn () => new CalendarChanges([$this->event()], 'cursor'),
            static fn () => new CalendarChanges([], ''),
        ] as $i => $invalid) {
            try {
                $invalid();
                $this->fail("value $i is refused");
            } catch (InvalidInput) {
                $this->addToAssertionCount(1);
            }
        }
        $this->expectException(\InvalidArgumentException::class);
        new CalendarRefusal('nope');
    }

    /** @param EventChanges $changes */
    private function event(array $changes = []): CalendarEvent
    {
        return (new CalendarEvent('Vendég – Megbeszélés', EventTime::at('2026-12-07T08:00', 'Europe/Budapest'), EventTime::at('2026-12-07T09:00', 'Europe/Budapest'),
            location: '101', description: 'Kapcsolattartó: Minta Tanár', busy: false, owner: 'porta', key: 'porta|1'))->with($changes);
    }
}
