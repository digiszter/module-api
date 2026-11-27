<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

/**
 * The rule of a role ({@see Role}): whether it holds for the logged-in user. The host asks it on every menu render, so it
 * answers from what one request may read once (keep what it read for the rest of the request).
 */
interface RoleRule
{
    public function holds(Actor $actor): bool;
}
