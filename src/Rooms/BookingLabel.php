<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/** A label of the room bookings that is not a room's own ({@see RoomBookings::labels()}): its id and its name. */
final readonly class BookingLabel
{
    public function __construct(public int $id, public string $name)
    {
    }
}
