<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

/**
 * Who may log in to the module's kiosk, by name ({@see Kiosk::$users}): the portal usage statistics list them, with how
 * they used it. A user's id is the subject of the kiosk's {@see CodeLogin}.
 */
interface KioskUsers
{
    /** @return list<KioskUser> by name */
    public function users(): array;
}
