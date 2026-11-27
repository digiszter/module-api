<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\School;

use Psr\Http\Message\ServerRequestInterface;

/**
 * The school's own network (port): the addresses the installation lists as inside the building (a kiosk's page meant
 * only for the school's screens, the registration of a new screen).
 */
interface SchoolNetwork
{
    /** Whether the request comes from inside the school's network. */
    public function contains(ServerRequestInterface $request): bool;
}
