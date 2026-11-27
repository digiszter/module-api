<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * A room of the school's room registry ({@see Rooms}): its name (what a module stores), the floor it is on (a key for
 * grouping, its label, and its place in the floors' order), its capacity (0: not given), its registry id (the room
 * booking's, {@see BookableRoom::$id}) and its number (its door sign, '' when it has none).
 */
final readonly class Room
{
    public function __construct(
        public string $name,
        public string $floor = '',
        public string $floorLabel = '',
        public int $floorOrder = 0,
        public int $capacity = 0,
        public int $id = 0,
        public string $number = '',
    ) {
    }
}
