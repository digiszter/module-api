<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/** An open room request of one of the module's items ({@see ItemBookings::openRequest()}): its id and when it was sent (a Unix time). */
final readonly class ItemRequest
{
    public function __construct(public int $id, public int $createdAt)
    {
    }
}
