<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\AccessControl;

use SchoolOs\ModuleApi\Integration\ExternalId;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * A batch of a source's events ({@see EntrySystemSource::events()}) and the cursor after them: where the next call
 * continues (null: nothing to continue from, the same cursor is asked again). The cursor is the source's own opaque
 * position, 1-128 printable ASCII characters.
 */
final readonly class EntryEventBatch
{
    /** A batch holds at most this many events. */
    public const MAX_EVENTS = 5000;

    /** @var list<EntryEvent> */
    public array $events;

    /** @param array<mixed> $events a list of {@see EntryEvent} */
    public function __construct(array $events, public ?string $cursor)
    {
        if ($cursor !== null && preg_match(ExternalId::VALUE, $cursor) !== 1) {
            throw new InvalidInput('A kurzor 1–128 nyomtatható ASCII-karakter, szóköz nélkül.');
        }
        if (count($events) > self::MAX_EVENTS) {
            throw new InvalidInput('Egy kötegben legfeljebb '.self::MAX_EVENTS.' esemény lehet.');
        }
        $list = [];
        foreach ($events as $event) {
            if (!$event instanceof EntryEvent) {
                throw new InvalidInput('Egy köteg eseményei EntryEvent-ek.');
            }
            $list[] = $event;
        }
        $this->events = $list;
    }
}
