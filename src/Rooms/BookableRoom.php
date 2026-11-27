<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * A room the room booking can book ({@see RoomBookings::rooms()}): its id, its name, its own booking label (or null),
 * whether its bookings wait for its owners' approval, and whether the staff may book it (a room that is not, Admin →
 * Termek, is booked by its owners and the host's own sources only).
 */
final readonly class BookableRoom
{
    public function __construct(public int $id, public string $name, public ?int $labelId = null, public bool $approval = false,
        public bool $bookable = true)
    {
    }
}
