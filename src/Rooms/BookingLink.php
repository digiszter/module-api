<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * A room's owner may tie a booking to one of the module's items in the booking form
 * ({@see \SchoolOs\ModuleApi\Registrar::bookingLink()}): the booking source (one of the module's, {@see BookingSource}),
 * the participant kind whose choices are the items ({@see BookingParticipantSource::kind()}), the section's title, the
 * select's label, the line under it, and the item's name in the „not for several rooms” message.
 */
final readonly class BookingLink
{
    public function __construct(
        public string $source,
        public string $kind,
        public string $label,
        public string $field,
        public string $note,
        public string $problem,
    ) {
    }
}
