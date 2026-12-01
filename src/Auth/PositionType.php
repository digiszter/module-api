<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A functional position the module's work expects (D-26): e.g. the treasurer of a foundation. While the module is on,
 * the installation's rights admin may create positions of this type in the organisation (with the default name, at most
 * `$maxHolders` holders at a time, null: any number; `$unit`: it belongs to an organisational unit). The type itself gives
 * no right: only the roles the admin gives the position do (a bundle may suggest itself for it, {@see PermissionBundle}).
 *
 * `$type`: `<module>.<name>`, the module's name first (`foundation.treasurer`); stable, the positions keep it.
 */
final readonly class PositionType
{
    public function __construct(public string $type, public string $name, public ?int $maxHolders = null, public bool $unit = false)
    {
        if (preg_match(PermissionBundle::ID, $type) !== 1) {
            throw new InvalidRegistration("A position type is <module>.<name> (lower-case letters, digits and _): $type");
        }
        // characters counted by PCRE, not mbstring: the host registers modules at bootstrap, also without that extension
        if (trim($name) === '' || preg_match('/^.{0,120}$/su', $name) !== 1) {
            throw new InvalidRegistration("The position type $type has no name of at most 120 characters");
        }
        if ($maxHolders !== null && ($maxHolders < 1 || $maxHolders > 255)) {
            throw new InvalidRegistration("The most holders of the position type $type is 1-255 or null: $maxHolders");
        }
    }

    /** The name of the module that declares it (the type's first part). */
    public function owner(): string
    {
        return strstr($this->type, '.', true) ?: '';
    }
}
