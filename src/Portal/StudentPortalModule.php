<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A module of the student portal: its key (its address, `/<key>`; lower-case letters and digits, unique in the
 * installation), its label in the usage statistics, and its handler.
 */
final readonly class StudentPortalModule
{
    /**
     * @param class-string<PortalHandler> $handler
     */
    public function __construct(public string $key, public string $label, public string $handler)
    {
        if (preg_match('/^[a-z][a-z0-9]*(-[a-z0-9]+)*$/', $key) !== 1 || strlen($key) < 2 || strlen($key) > 40) {
            throw new InvalidRegistration("A portal module key is lower-case letters, digits and -: $key");
        }
        if (trim($label) === '') {
            throw new InvalidRegistration("The portal module $key has no label");
        }
    }
}
