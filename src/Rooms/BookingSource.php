<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A source of room bookings the module manages ({@see RoomBookings}): its key (stored with each booking; start it with
 * the module's code), its label in the room booking, the words that find it in the booking search, where the staff
 * manage these bookings (shown instead of the edit buttons: „a Szent Imre-nap előadásainál (Szín → Előadások)”) and
 * how a booking of it is called („a Szent Imre-napi előadás”). Without the last two (both empty), the room booking edits
 * the source's bookings as its own ones (a room's owner may also restore them).
 */
final readonly class BookingSource
{
    /**
     * @param list<string> $words
     */
    public function __construct(
        public string $key,
        public string $label,
        public string $managedWhere,
        public string $itemNoun,
        public array $words = [],
    ) {
        if (preg_match('/^[a-z][a-z0-9_]{0,31}$/', $key) !== 1) {
            throw new InvalidRegistration("A booking source's key is lower-case letters, digits and _: $key");
        }
        if (trim($label) === '' || (trim($managedWhere) === '') !== (trim($itemNoun) === '')) {
            throw new InvalidRegistration("The booking source $key needs a label, and where it is managed together with its item's noun");
        }
    }
}
