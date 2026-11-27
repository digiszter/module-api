<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * The outcome of the room requests of the module's items ({@see ItemBookings::request()},
 * {@see \SchoolOs\ModuleApi\Registrar::roomRequestSource()}): when the room officers fulfil one, the request books the
 * room for the item (the bookings are the item's own) and the item gets the room; when it closes unfulfilled (rejected,
 * withdrawn, expired), the item no longer asks for a room.
 */
interface RoomRequestSource
{
    /** The request was fulfilled, the bookings are already the item's: the room is the item's place. */
    public function roomAssigned(int $itemId, int $roomId): void;

    /** The item's request closed unfulfilled: it no longer asks for a room. */
    public function requestClosed(int $itemId): void;
}
