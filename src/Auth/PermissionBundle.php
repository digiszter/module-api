<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A permission bundle the module proposes (D-26): a named set of its own rights for one kind of work, versioned. It is
 * an offer, never a grant: the installation's rights admin sees it with its effect (who gains and loses what) and takes
 * it over as a role, or updates the role to a newer version, by approving it. Until then, and while the module is
 * switched off or removed, the bundle gives nobody anything. The module has no way to give a right itself.
 *
 * `$id`: `<module>.<name>`, the module's name first (`example_notes.editor`); stable, the approved role is remembered by
 * it. `$version`: a whole number from 1, raised whenever `$rights` change (the admin is offered the update with its
 * difference; a right the newer version drops is taken off the role, one it adds is added). `$rights`: the module's own
 * grantable rights only (a screen's `<key>_o`/`<key>_i` of a screen without a role, an action right of its main
 * modules); the host refuses a bundle with any other at startup. `$positions`: the position types it is meant for (an
 * institutional type of the host, `school.director`, or one the module declares, {@see PositionType}), shown with the
 * offer. `$unit`: it is meant for a position of an organisational unit, not of the whole institution (the module asks its
 * rights with the unit, {@see Permissions}).
 */
final readonly class PermissionBundle
{
    /** The shape of a bundle's id and of a position type: `<namespace>.<name>`. */
    public const ID = '/^[a-z][a-z0-9_]{1,39}\.[a-z][a-z0-9_]{1,59}$/';

    /** The shape of a right's key. */
    public const RIGHT = '/^[a-z][a-z0-9_]{1,63}$/';

    /** @var list<string> */
    public array $rights;

    /** @var list<string> */
    public array $positions;

    /**
     * @param list<string> $rights
     * @param list<string> $positions
     */
    public function __construct(
        public string $id,
        public int $version,
        public string $name,
        array $rights,
        public string $description = '',
        array $positions = [],
        public bool $unit = false,
    ) {
        if (preg_match(self::ID, $id) !== 1) {
            throw new InvalidRegistration("A permission bundle's id is <module>.<name> (lower-case letters, digits and _): $id");
        }
        if ($version < 1) {
            throw new InvalidRegistration("The version of the permission bundle $id is a whole number from 1: $version");
        }
        // characters counted by PCRE, not mbstring: the host registers modules at bootstrap, also without that extension
        if (trim($name) === '' || preg_match('/^.{0,60}$/su', $name) !== 1) {
            throw new InvalidRegistration("The permission bundle $id has no name of at most 60 characters");
        }
        if ($rights === [] || count(array_unique($rights)) !== count($rights)) {
            throw new InvalidRegistration("The permission bundle $id lists no right, or one twice");
        }
        foreach ($rights as $right) {
            if (preg_match(self::RIGHT, $right) !== 1) {
                throw new InvalidRegistration("A right of the permission bundle $id is lower-case letters, digits and _: $right");
            }
        }
        if (count(array_unique($positions)) !== count($positions)) {
            throw new InvalidRegistration("The permission bundle $id lists a position type twice");
        }
        foreach ($positions as $position) {
            if (preg_match(self::ID, $position) !== 1) {
                throw new InvalidRegistration("A position type of the permission bundle $id is <namespace>.<name>: $position");
            }
        }
        $this->rights = $rights;
        $this->positions = $positions;
    }

    /** The name of the module that proposes it (the id's first part). */
    public function owner(): string
    {
        return strstr($this->id, '.', true) ?: '';
    }
}
