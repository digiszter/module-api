<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * What an item's booking made ({@see ItemBookings::book()}): the room's name, how many occasions were booked, the ones
 * left out because the room was taken (as text), and whether they wait for the room owner's
 * approval (the owners got a letter).
 */
final readonly class BookingOutcome
{
    /** @param list<string> $skipped */
    public function __construct(public string $roomName, public int $count, public array $skipped, public bool $pending)
    {
    }
}
