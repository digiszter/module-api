<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

/** A user of the module's kiosk ({@see KioskUsers}): their id (the login's subject), their name and a short detail. */
final readonly class KioskUser
{
    public function __construct(public string $id, public string $name, public string $detail = '')
    {
    }
}
