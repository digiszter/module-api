<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

/** A time slot of a programme ({@see Programme}): its label, its time (`HH:MM`) and its items. */
final readonly class ProgrammeSlot
{
    /** @param list<ProgrammeItem> $items */
    public function __construct(public string $label, public string $start, public string $end, public array $items)
    {
    }
}
