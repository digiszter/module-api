<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalCalendar;

use DateTimeImmutable;
use DateTimeZone;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * An event's start or end: a date (an all-day event; the end is the day after the last one) or a wall time with its
 * IANA time zone (`2026-03-30T08:00` in `Europe/Budapest`). Never a bare UTC instant: a future event keeps its wall time
 * across a daylight saving change. A wall time the zone skips (the hour the clocks jump over) is refused; an hour the
 * zone repeats means its first pass (as RFC 5545 says).
 */
final readonly class EventTime
{
    private function __construct(public ?string $date, public ?string $local, public ?string $zone)
    {
    }

    /** A day (`Y-m-d`) of an all-day event. */
    public static function allDay(string $date): self
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date, new DateTimeZone('UTC'));
        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidInput("Az egész napos esemény napja Y-m-d dátum: $date");
        }
        return new self($date, null, null);
    }

    /** A wall time (`Y-m-d\TH:i` or `Y-m-d\TH:i:s`) in an IANA time zone (`Europe/Budapest`). */
    public static function at(string $local, string $zone): self
    {
        if (!in_array($zone, DateTimeZone::listIdentifiers(), true)) {
            throw new InvalidInput("Az időzóna IANA-név (pl. Europe/Budapest): $zone");
        }
        $local = strlen($local) === 16 ? $local.':00' : $local;
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i:s', $local, new DateTimeZone($zone));
        if ($parsed === false || $parsed->format('Y-m-d\TH:i:s') !== $local) {
            throw new InvalidInput("Az időpont létező helyi idő (Y-m-d\\TH:i) az időzónában: $local $zone");
        }
        return new self(null, $local, $zone);
    }

    /** An instant as the wall time of the zone. */
    public static function of(DateTimeImmutable $instant, string $zone): self
    {
        return self::at($instant->setTimezone(new DateTimeZone($zone))->format('Y-m-d\TH:i:s'), $zone);
    }

    public function isAllDay(): bool
    {
        return $this->date !== null;
    }

    /** The instant it stands for; an all-day one's midnight in `$zone` (the school's). */
    public function instant(string $zone = 'UTC'): DateTimeImmutable
    {
        if ($this->date !== null) {
            return new DateTimeImmutable($this->date.'T00:00:00', new DateTimeZone($zone));
        }
        $tz = new DateTimeZone((string) $this->zone);
        $instant = new DateTimeImmutable((string) $this->local, $tz);
        // a repeated hour: its first pass (RFC 5545), whichever the runtime picked
        $earlier = (new DateTimeImmutable('@'.($instant->getTimestamp() - 3600)))->setTimezone($tz);
        return $earlier->format('Y-m-d\TH:i:s') === $this->local ? $earlier : $instant;
    }

    public function equals(self $other): bool
    {
        return $this->data() === $other->data();
    }

    /** @return array{date:string}|array{local:string,zone:string} */
    public function data(): array
    {
        return $this->date !== null ? ['date' => $this->date] : ['local' => (string) $this->local, 'zone' => (string) $this->zone];
    }
}
