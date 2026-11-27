<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * A room booking tied to one of the module's items ({@see ItemBookings::ofItem()}): its id, its room's id and name, its
 * day (`Y-m-d`) and time (`HH:MM`; `$time` as the room booking writes it, „08:00–10:00”), its state (one of the
 * constants) and whether the item made it itself (`$own`) or a room's owner attached it to the item.
 */
final readonly class ItemBooking
{
    public const PENDING = 'fuggoben';
    public const APPROVED = 'jovahagyva';
    public const REJECTED = 'elutasitva';
    public const REVOKED = 'visszavonva';
    public const EXPIRED = 'lejart';

    public function __construct(
        public int $id,
        public int $roomId,
        public string $roomName,
        public string $day,
        public string $start,
        public string $end,
        public string $time,
        public string $state,
        public bool $own,
    ) {
    }
}
