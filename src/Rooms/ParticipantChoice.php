<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/** A choice of a booking participant kind ({@see BookingParticipantSource}): its key, its name and its headcount. */
final readonly class ParticipantChoice
{
    public function __construct(public string $key, public string $name, public int $count)
    {
    }
}
