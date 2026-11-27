<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

use DateTimeImmutable;

/**
 * The room bookings and room requests of the module's items (port), for a module whose item (an activity …) books its
 * room by itself, in one booking or a series, or asks the room officers for one: the booking source is one of the module's
 * ({@see \SchoolOs\ModuleApi\Registrar::bookingSource()}; a room request's outcome comes back through its
 * {@see RoomRequestSource}). The item's own bookings (`own`) are the ones it made; a room's owner may attach a booking of
 * the room to the item too: those are the owner's, the item only shows them. Every rule of the booking stays the room
 * booking's: an approval room's booking waits for its owners (they get a letter), a taken occasion is left out of a
 * series, the room officers get the request's letter.
 *
 * A bad input or a refusal of the booking is an {@see \SchoolOs\ModuleApi\InvalidInput} with the room booking's message.
 */
interface ItemBookings
{
    /**
     * The item's live and decided bookings from the day on (not the cancelled and the deleted ones), by day and start.
     *
     * @return list<ItemBooking>
     */
    public function ofItem(string $source, int $itemId, DateTimeImmutable $from): array;

    /**
     * Books the room for the item in the bookers' name: one booking, or the series of the plan's rule ({@see BookingPlan::$rule});
     * the bookings are the item's own. Null when the room is no bookable room.
     */
    public function book(string $source, int $itemId, int $roomId, BookingPlan $plan, int $bookerId, DateTimeImmutable $now): ?BookingOutcome;

    /**
     * Sends a room request for the item in the requester's name (`$needs`: what the room officers read); its outcome
     * comes back through the source's {@see RoomRequestSource}.
     */
    public function request(string $source, int $itemId, BookingPlan $plan, string $needs, int $requesterId, DateTimeImmutable $now): void;

    /**
     * Cancels the item's own live bookings that have not started yet (the room's owner may restore them).
     *
     * @return int how many were cancelled
     */
    public function cancelOwn(string $source, int $itemId, int $actorId, DateTimeImmutable $now): int;

    /**
     * Withdraws the item's open room request.
     *
     * @return int how many were withdrawn
     */
    public function withdrawRequest(string $source, int $itemId, DateTimeImmutable $now): int;

    /**
     * Detaches the bookings a room's owner attached to the item (they stay the owner's), as when the item is deleted.
     *
     * @return int how many were detached
     */
    public function detach(string $source, int $itemId): int;

    /** The item's open room request, or null. */
    public function openRequest(string $source, int $itemId): ?ItemRequest;

    /** The reason given when the item's last room request was rejected ('' without one); null when the last one was not rejected or there is none. */
    public function lastRejection(string $source, int $itemId): ?string;

    /**
     * The bookable rooms' freedom for the plan ({@see RoomAvailability}), by room id, on its first occasions (a day, or a
     * series' first days without the breaks); the bookings of `$except` do not count (the item's own, booked again).
     *
     * @param list<int> $except
     * @return array<int,RoomAvailability>
     */
    public function availability(BookingPlan $plan, array $except = []): array;

    /**
     * The room of each item's next live booking a room's owner attached to it (not its own), from the day on, by item id
     * (an item without one is missing).
     *
     * @param list<int> $itemIds
     * @return array<int,string> item id → room name
     */
    public function attachedRoomNames(string $source, array $itemIds, DateTimeImmutable $from): array;

    /**
     * The names of rooms of the registry by their id, active or not (an unknown id is missing).
     *
     * @param list<int> $roomIds
     * @return array<int,string>
     */
    public function roomNames(array $roomIds): array;

    /**
     * The students of an item's bookings changed (a booking participant kind of the module, {@see BookingParticipantSource}):
     * the room booking brings the students' absences of its approved bookings in line.
     */
    public function participantsChanged(): void;
}
