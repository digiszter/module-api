<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * How free a room is for a booking plan ({@see ItemBookings::availability()}): on how many of the plan's first occasions
 * (`$occasions`) it is taken (a lesson, a fixed use of the room, a live booking), with a few of them as text.
 */
final readonly class RoomAvailability
{
    /** @param list<string> $examples */
    public function __construct(public int $conflicts, public int $occasions, public array $examples)
    {
    }
}
