<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\AccessControl;

use DateTimeImmutable;
use SchoolOs\ModuleApi\Integration\ExternalId;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * The access system's person directory at one moment (`core.entry_system` 1.0, the {@see EntrySystemSource::PEOPLE}
 * capability). A full list names every person of the source (one left out is no longer there); a partial one only the
 * listed people (the others stay). `$id` is the list's stable id at the source (sent again, the same), `$takenAt` the
 * moment it shows: a list older than one already taken writes nothing over the newer data.
 */
final readonly class EntryPeople
{
    /** A list holds at most this many people. */
    public const MAX_PEOPLE = 5000;

    /** @var list<EntryPerson> */
    public array $people;

    /** @param array<mixed> $people a list of {@see EntryPerson} */
    public function __construct(public string $id, public DateTimeImmutable $takenAt, public bool $full, array $people)
    {
        if (preg_match(ExternalId::VALUE, $id) !== 1) {
            throw new InvalidInput('A névsor azonosítója 1–128 nyomtatható ASCII-karakter, szóköz nélkül.');
        }
        if (count($people) > self::MAX_PEOPLE) {
            throw new InvalidInput('Egy névsorban legfeljebb '.self::MAX_PEOPLE.' személy lehet.');
        }
        $list = [];
        foreach ($people as $person) {
            if (!$person instanceof EntryPerson) {
                throw new InvalidInput('Egy névsor elemei EntryPerson-ök.');
            }
            if (isset($list[$person->id])) {
                throw new InvalidInput('Egy személy kétszer szerepel a névsorban.');
            }
            $list[$person->id] = $person;
        }
        if ($full && $list === []) {
            throw new InvalidInput('Üres teljes névsor: valószínűleg hibás a küldés, a meglévőt nem töröljük.');
        }
        $this->people = array_values($list);
    }

    /** @return array<string,mixed> the message's `data` (the integration contract's `entry-events/schema-1.0.json`) */
    public function data(): array
    {
        return ['type' => 'people', 'snapshot' => $this->full ? 'full' : 'partial',
            'people' => array_map(static fn (EntryPerson $p): array => $p->data(), $this->people)];
    }
}
