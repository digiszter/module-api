<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Menu;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A screen of the module in another main module's menu ({@see \SchoolOs\ModuleApi\Registrar::placedScreen()}): the host's
 * main module (its title, `Iskola`), the screen, the group of that menu it goes into (a key of the host's menu, ''
 * none) and the screen it goes before (a key of the host's menu, '': at the end). The screen is the module's: its route,
 * its rights or its role.
 */
final readonly class PlacedScreen
{
    public function __construct(public string $mainModule, public Screen $screen, public string $group = '', public string $before = '')
    {
        if (trim($mainModule) === '') {
            throw new InvalidRegistration("The placed screen {$screen->key} names no main module");
        }
    }
}
