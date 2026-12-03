<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\AccessControl;

use DateTimeImmutable;
use SchoolOs\ModuleApi\Integration\ExternalId;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * One pass at a door of the access system (`core.entry_system` 1.0).
 *
 * - `$id`: the event's stable id at the source (sent again, the same; 1-128 printable ASCII characters);
 * - `$occurredAt`: when it happened, with its offset (the host keeps it in the school's time zone);
 * - `$person`: the person's stable id at the source, the one of its directory ({@see EntryPeople}); null only for a
 *   card the source did not know ({@see UNKNOWN_CARD});
 * - `$door`: the door's stable id at the source, `$doorName` its name for the screens ('' if none: the id is shown);
 * - `$point`: what the door is for the school, normalised: an {@see ENTRANCE} of the building with a reader for each
 *   direction; a {@see BOTH_WAYS} entrance with one reader for both (a tap of someone inside is a leaving); an
 *   {@see ENTRY_ONLY} entrance that counts only when coming in (a tap of someone inside is no pass); an {@see INSIDE}
 *   door: only that the person was in the building (the host keeps no door name and no direction of it);
 * - `$direction`: {@see IN} or {@see OUT} at an entrance, {@see NONE} at an inside door.
 */
final readonly class EntryEvent
{
    public const ENTRANCE = 'entrance';
    public const BOTH_WAYS = 'both_ways';
    public const ENTRY_ONLY = 'entry_only';
    public const INSIDE = 'inside';
    public const POINTS = [self::ENTRANCE, self::BOTH_WAYS, self::ENTRY_ONLY, self::INSIDE];

    public const IN = 'in';
    public const OUT = 'out';
    public const NONE = 'none';

    /** The pass was let through (a known card). */
    public const GRANTED = 'granted';
    /** A card the source did not know: counted, it has no person. */
    public const UNKNOWN_CARD = 'unknown_card';

    /** The longest door name kept (the stored column). */
    public const MAX_DOOR_NAME = 60;

    public function __construct(
        public string $id,
        public DateTimeImmutable $occurredAt,
        public ?string $person,
        public string $door,
        public string $doorName,
        public string $point,
        public string $direction,
        public string $result = self::GRANTED,
    ) {
        foreach (['az esemény' => $id, 'az ajtó' => $door] + ($person === null ? [] : ['a személy' => $person]) as $what => $value) {
            if (preg_match(ExternalId::VALUE, $value) !== 1) {
                throw new InvalidInput("$what azonosítója 1–128 nyomtatható ASCII-karakter, szóköz nélkül.");
            }
        }
        if (mb_strlen($doorName) > self::MAX_DOOR_NAME || $doorName !== trim($doorName) || preg_match('/[\x00-\x1F\x7F]/', $doorName) === 1) {
            throw new InvalidInput('Az ajtó neve legfeljebb '.self::MAX_DOOR_NAME.' karakter, vezérlőkarakter és szélső szóköz nélkül.');
        }
        if (!in_array($point, self::POINTS, true)) {
            throw new InvalidInput('A point értéke: '.implode(', ', self::POINTS).'.');
        }
        if ($point === self::INSIDE ? $direction !== self::NONE : !in_array($direction, [self::IN, self::OUT], true)) {
            throw new InvalidInput('A direction a bejáraton in vagy out, belső ajtón none.');
        }
        if (!in_array($result, [self::GRANTED, self::UNKNOWN_CARD], true)) {
            throw new InvalidInput('A result értéke granted vagy unknown_card.');
        }
        if (($result === self::UNKNOWN_CARD) !== ($person === null)) {
            throw new InvalidInput('A person kötelező, és csak az ismeretlen kártyánál (unknown_card) hiányzik.');
        }
    }

    /** @return array<string,mixed> the message's `data` (the integration contract's `entry-events/schema-1.0.json`) */
    public function data(): array
    {
        return ['type' => 'event'] + ($this->person === null ? [] : ['person' => $this->person])
            + ['door' => $this->door] + ($this->doorName === '' ? [] : ['door_name' => $this->doorName])
            + ['point' => $this->point, 'direction' => $this->direction, 'result' => $this->result];
    }
}
