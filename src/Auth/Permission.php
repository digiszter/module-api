<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * What the module declares about one of its own rights (D-26): a screen's `<key>_o`/`<key>_i` or an action right of its
 * main modules, which give the right its key and label. `$sensitive`: the right signs, pays or otherwise acts for the
 * institution: it never passes to a substitute of a position (the host refuses it in a substitution), and the host marks
 * it in an offer. `$unit`: the module asks the right in an organisational unit ({@see Permissions} with a unit), so the
 * admin may give it through a position of a unit. The host refuses a declaration of a right that is not the module's.
 */
final readonly class Permission
{
    public function __construct(public string $right, public bool $sensitive = false, public bool $unit = false)
    {
        if (preg_match(PermissionBundle::RIGHT, $right) !== 1) {
            throw new InvalidRegistration("A right's key is lower-case letters, digits and _: $right");
        }
    }
}
