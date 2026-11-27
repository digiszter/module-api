<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A module of the parent portal: its key (its address on the parent portal, `/<key>`; lower-case letters, digits and
 * `-`, unique among the parent portal's modules), its label in the usage statistics, its handler, and the parent portal
 * module its tile stands before (a key of the portal; '' at the end).
 */
final readonly class ParentPortalModule
{
    /**
     * @param class-string<ParentPortalHandler> $handler
     */
    public function __construct(public string $key, public string $label, public string $handler, public string $before = '')
    {
        if (preg_match('/^[a-z][a-z0-9]*(-[a-z0-9]+)*$/', $key) !== 1 || strlen($key) < 2 || strlen($key) > 40) {
            throw new InvalidRegistration("A parent portal module key is lower-case letters, digits and -: $key");
        }
        if (trim($label) === '') {
            throw new InvalidRegistration("The parent portal module $key has no label");
        }
    }
}
