<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

/**
 * The rights a module declares and proposes (D-26), an optional extension of {@see \SchoolOs\ModuleApi\Registrar}: a
 * host of this API version gives a registrar implementing both, an older registrar implementation stays valid without
 * it. A module asks for it in its `register()`:
 *
 *     if ($registrar instanceof PermissionRegistrar) {
 *         $registrar->permissionBundle(new PermissionBundle('example_notes.reader', 1, 'Jegyzetek olvasója', ['example_notes_o']));
 *     }
 *
 * Nothing here grants a right: a bundle is an offer the installation's rights admin approves as a role.
 */
interface PermissionRegistrar
{
    /**
     * What the module declares about one of its own rights: whether it is sensitive (never passes to a substitute) and
     * whether it is asked in an organisational unit. Once per right.
     */
    public function permission(Permission $permission): void;

    /**
     * A permission bundle the module proposes: an offer of its own rights the installation's rights admin may approve
     * as a role; registering it grants nothing. Its id starts with the module's name.
     */
    public function permissionBundle(PermissionBundle $bundle): void;

    /** A functional position type the module expects; its type starts with the module's name, it grants nothing. */
    public function positionType(PositionType $type): void;
}
