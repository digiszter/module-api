<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalCalendar;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * One event of a calendar ({@see CalendarProvider}), vendor-neutral.
 *
 * - the content: `$title`, `$start` and `$end` (both all-day or both timed; the end after the start), `$location`,
 *   `$description` (plain text), `$busy` (whether it occupies the time), `$tone` (a colour role: `muted` for what does
 *   not take place, `strong` for what stands out; null: the calendar's default), `$attendees` (with
 *   {@see CalendarProvider::ATTENDEES});
 * - the host's marks, kept by the provider: `$owner` (the host's use case, e.g. `porta`; null: a foreign event) and
 *   `$key` (the host's stable id of it, unique per calendar and owner), `$properties` (the host's own private values,
 *   e.g. a fingerprint; at most 10, a name of lower-case letters, digits and `_`, a value of at most 1024 bytes);
 * - the provider's: `$id` (its own stable id, null before it is stored), `$version` (with
 *   {@see CalendarProvider::VERSIONS}), `$status` (`confirmed`; `cancelled`: deleted; `moved`: moved to another
 *   calendar, it can be written no more), `$series` and `$originalStart` (an occurrence of a recurring series: the
 *   series' id and the occurrence's original start), `$recurrence` (a series read as one event).
 *
 * @phpstan-type EventChanges array{title?:string, start?:EventTime, end?:EventTime, location?:string, description?:string,
 *     busy?:bool, tone?:?string, attendees?:list<Attendee>, owner?:?string, key?:?string, properties?:array<string,string>,
 *     id?:?string, version?:?string, status?:string, series?:?string, originalStart?:?EventTime, recurrence?:?EventRecurrence}
 */
final readonly class CalendarEvent
{
    public const CONFIRMED = 'confirmed';
    public const CANCELLED = 'cancelled';
    public const MOVED = 'moved';

    public const MUTED = 'muted';
    public const STRONG = 'strong';

    /** The fields an update names ({@see CalendarProvider::update()}); `time` is the start and the end together. */
    public const TITLE = 'title';
    public const TIME = 'time';
    public const LOCATION = 'location';
    public const DESCRIPTION = 'description';
    public const BUSY = 'busy';
    public const TONE = 'tone';
    public const ATTENDEES = 'attendees';
    public const FIELDS = [self::TITLE, self::TIME, self::LOCATION, self::DESCRIPTION, self::BUSY, self::TONE, self::ATTENDEES];

    /** The shape of an owner's name and of a property's name. */
    public const NAME = '/^[a-z][a-z0-9_]{0,31}$/';

    /** @var list<Attendee> */
    public array $attendees;

    /** @var array<string,string> */
    public array $properties;

    /**
     * @param array<mixed> $attendees a list of {@see Attendee}s
     * @param array<mixed> $properties name → value, both strings
     */
    public function __construct(
        public string $title,
        public EventTime $start,
        public EventTime $end,
        public string $location = '',
        public string $description = '',
        public bool $busy = true,
        public ?string $tone = null,
        array $attendees = [],
        public ?string $owner = null,
        public ?string $key = null,
        array $properties = [],
        public ?string $id = null,
        public ?string $version = null,
        public string $status = self::CONFIRMED,
        public ?string $series = null,
        public ?EventTime $originalStart = null,
        public ?EventRecurrence $recurrence = null,
    ) {
        self::text($title, 1024, 'A cím');
        self::text($location, 1024, 'A helyszín');
        self::text($description, 8192, 'A leírás', true);
        if ($start->isAllDay() !== $end->isAllDay()) {
            throw new InvalidInput('A kezdés és a vége vagy mindkettő egész napos, vagy mindkettő időpont.');
        }
        if ($end->instant() <= $start->instant()) {
            throw new InvalidInput('Az esemény vége a kezdése utánra esik.');
        }
        if ($tone !== null && !in_array($tone, [self::MUTED, self::STRONG], true)) {
            throw new InvalidInput("Az esemény színszerepe muted vagy strong: $tone");
        }
        if (count($attendees) > 100) {
            throw new InvalidInput('Egy eseménynek legfeljebb 100 meghívottja lehet.');
        }
        $guests = [];
        foreach ($attendees as $attendee) {
            if (!$attendee instanceof Attendee || isset($guests[$attendee->email])) {
                throw new InvalidInput('A meghívottak különböző Attendee-k.');
            }
            $guests[$attendee->email] = $attendee;
        }
        if (($owner === null) !== ($key === null)) {
            throw new InvalidInput('A gazda (owner) és a kulcs (key) együtt jelöli a saját eseményt.');
        }
        if ($owner !== null && preg_match(self::NAME, $owner) !== 1) {
            throw new InvalidInput("Az esemény gazdája kisbetű, számjegy és _ (legfeljebb 32): $owner");
        }
        if ($key !== null) {
            self::text($key, 512, 'A kulcs');
        }
        if (count($properties) > 10) {
            throw new InvalidInput('Egy eseménynek legfeljebb 10 saját tulajdonsága lehet.');
        }
        $own = [];
        foreach ($properties as $name => $value) {
            if (!is_string($name) || preg_match(self::NAME, $name) !== 1 || !is_string($value) || strlen($value) > 1024 || preg_match('//u', $value) !== 1) {
                throw new InvalidInput('Egy saját tulajdonság neve kisbetű, számjegy és _, az értéke legfeljebb 1024 bájt szöveg.');
            }
            $own[$name] = $value;
        }
        if ($id !== null && preg_match('/^[\x21-\x7E]{1,1024}$/', $id) !== 1) {
            throw new InvalidInput('Az esemény azonosítója 1–1024 nyomtatható ASCII-karakter.');
        }
        if (!in_array($status, [self::CONFIRMED, self::CANCELLED, self::MOVED], true)) {
            throw new InvalidInput("Az esemény állapota confirmed, cancelled vagy moved: $status");
        }
        if (($series === null) !== ($originalStart === null)) {
            throw new InvalidInput('Egy sorozat alkalma a sorozatot és az eredeti kezdését is megnevezi.');
        }
        $this->attendees = array_values($guests);
        ksort($own);
        $this->properties = $own;
    }

    /** Whether the host wrote it (it has an owner and a key). */
    public function isManaged(): bool
    {
        return $this->owner !== null;
    }

    public function isLive(): bool
    {
        return $this->status === self::CONFIRMED;
    }

    /**
     * The same event with other values: what the host or the provider changes (e.g. the stored id, version, status, or
     * the properties), checked as a new one.
     *
     * @param EventChanges $changes constructor argument name → value
     */
    public function with(array $changes): self
    {
        foreach (array_keys($changes) as $name) {
            if (!property_exists($this, $name)) {
                throw new InvalidInput("Az eseménynek nincs ilyen mezője: $name");
            }
        }
        $has = static fn (string $name): bool => array_key_exists($name, $changes);
        return new self(
            $changes['title'] ?? $this->title,
            $changes['start'] ?? $this->start,
            $changes['end'] ?? $this->end,
            $changes['location'] ?? $this->location,
            $changes['description'] ?? $this->description,
            $changes['busy'] ?? $this->busy,
            $has('tone') ? $changes['tone'] ?? null : $this->tone,
            $changes['attendees'] ?? $this->attendees,
            $has('owner') ? $changes['owner'] ?? null : $this->owner,
            $has('key') ? $changes['key'] ?? null : $this->key,
            $changes['properties'] ?? $this->properties,
            $has('id') ? $changes['id'] ?? null : $this->id,
            $has('version') ? $changes['version'] ?? null : $this->version,
            $changes['status'] ?? $this->status,
            $has('series') ? $changes['series'] ?? null : $this->series,
            $has('originalStart') ? $changes['originalStart'] ?? null : $this->originalStart,
            $has('recurrence') ? $changes['recurrence'] ?? null : $this->recurrence,
        );
    }

    /**
     * The value of one of {@see FIELDS}, comparable: two events have the same field if these are equal.
     */
    public function field(string $field): mixed
    {
        return match ($field) {
            self::TITLE => $this->title,
            self::TIME => [$this->start->data(), $this->end->data()],
            self::LOCATION => $this->location,
            self::DESCRIPTION => rtrim(str_replace("\r\n", "\n", $this->description)),
            self::BUSY => $this->busy,
            self::TONE => $this->tone,
            self::ATTENDEES => self::emails($this->attendees),
            default => throw new InvalidInput("Ismeretlen eseménymező: $field"),
        };
    }

    /**
     * The fields among `$fields` in which this and the other event differ.
     *
     * @param list<string> $fields
     * @return list<string>
     */
    public function differences(self $other, array $fields = self::FIELDS): array
    {
        return array_values(array_filter($fields, fn (string $field): bool => $this->field($field) !== $other->field($field)));
    }

    /** @return array<string,mixed> the event as data (a fixture, a log of counts never holds it) */
    public function data(): array
    {
        return array_filter([
            'id' => $this->id, 'owner' => $this->owner, 'key' => $this->key, 'version' => $this->version, 'status' => $this->status,
            'title' => $this->title, 'start' => $this->start->data(), 'end' => $this->end->data(), 'location' => $this->location,
            'description' => $this->description, 'busy' => $this->busy, 'tone' => $this->tone,
            'attendees' => array_map(static fn (Attendee $a): array => array_filter(['email' => $a->email, 'response' => $a->response]), $this->attendees),
            'properties' => $this->properties, 'series' => $this->series, 'original_start' => $this->originalStart?->data(),
            'recurrence' => $this->recurrence?->data(),
        ], static fn (mixed $value): bool => $value !== null && $value !== '' && $value !== []);
    }

    /**
     * @param list<Attendee> $attendees
     * @return list<string>
     */
    private static function emails(array $attendees): array
    {
        $emails = array_map(static fn (Attendee $attendee): string => $attendee->email, $attendees);
        sort($emails);
        return $emails;
    }

    private static function text(string $value, int $max, string $what, bool $lines = false): void
    {
        $control = $lines ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/' : '/[\x00-\x1F\x7F]/';
        if (strlen($value) > $max || preg_match('//u', $value) !== 1 || preg_match($control, $value) === 1) {
            throw new InvalidInput("$what legfeljebb $max bájt szöveg, vezérlőkarakter nélkül.");
        }
    }
}
