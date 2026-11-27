<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * A visitor the reception expects ({@see ReceptionVisitorSource}): the day (`Y-m-d`), the time (`HH:MM`, '' for the whole
 * day; an arrival has only a start), the visitor's name, what the visit is about, the room, the car's plate and the host.
 */
final readonly class ReceptionVisitor
{
    public function __construct(
        public string $date,
        public string $start,
        public string $end,
        public string $name,
        public string $about,
        public string $room = '',
        public bool $arrival = false,
        public string $plate = '',
        public string $host = '',
    ) {
    }
}
