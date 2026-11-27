<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * A room booking a module made for one of its items ({@see RoomBookings}): the booking's id, the room's id, the day
 * (`Y-m-d`), the time (`HH:MM`), the title, the label, whether it is approved and live, and the account that booked it.
 */
final readonly class Booking
{
    public function __construct(
        public int $id,
        public int $roomId,
        public string $date,
        public string $start,
        public string $end,
        public string $title,
        public ?int $labelId,
        public bool $approved,
        public ?int $bookerId,
    ) {
    }
}
