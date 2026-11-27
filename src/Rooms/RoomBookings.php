<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

use DateTimeImmutable;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * The room booking, for the bookings a module manages (a port of the host): each booking belongs to one of the module's
 * items (an id of its own) under a booking source the module registered ({@see BookingSource}). The host keeps them
 * in the room booking like the others (the calendars, the conflicts, the approval), and the staff cannot edit them
 * there. The calls run in the module's database transaction.
 */
interface RoomBookings
{
    /** The longest title a booking keeps (a longer one is cut). */
    public const TITLE_MAX = 120;

    /**
     * The rooms the booking can book (the active ones).
     *
     * @return list<BookableRoom>
     */
    public function rooms(): array;

    /**
     * The active booking labels that are not a room's own.
     *
     * @return list<BookingLabel>
     */
    public function labels(): array;

    /** The label a booking with the chosen label gets in a room with its own label (the room's own label wins, or the chosen one). */
    public function labelFor(?int $chosenLabelId, ?int $roomLabelId): ?int;

    /**
     * The source's bookings on `$from` or later, by the module's item id.
     *
     * @return array<int,Booking>
     */
    public function ofSource(string $source, DateTimeImmutable $from): array;

    /** The booking of the item, or null. */
    public function find(string $source, int $itemId): ?Booking;

    /**
     * Books the room for the item (or moves the item's booking): approved at once, booked by `$bookerId`. A booking of
     * the same time imported from a calendar is taken over, unless `$takeOverImported` is false (then it is a conflict too).
     *
     * @throws InvalidInput when the room is not free then (the message names the conflicts)
     */
    public function book(string $source, int $itemId, int $roomId, DateTimeImmutable $day, string $start, string $end, string $title,
        string $description, int $bookerId, DateTimeImmutable $now, ?int $labelId = null, bool $takeOverImported = true): void;

    /** Removes the item's booking (none: nothing happens). */
    public function remove(string $source, int $itemId): void;

    /**
     * Detaches the item's booking from it: the booking stays as the room's past (one that has begun), it is no longer the
     * item's and the module no longer manages it (none: nothing happens).
     */
    public function detach(string $source, int $itemId): void;

    /**
     * What takes the room then (one line each), apart from the booking `$exceptBookingId`.
     *
     * @return list<string>
     */
    public function conflicts(int $roomId, DateTimeImmutable $day, string $start, string $end, ?int $exceptBookingId = null): array;
}
