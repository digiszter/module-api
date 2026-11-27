<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A role of the module: its key (lower-case letters, digits and _, unique in the installation; start it with the
 * module's name) and its rule. A screen with this role ({@see \SchoolOs\ModuleApi\Menu\Screen::$role}) is in the menu of
 * whom the rule holds for, instead of whom its read right is given to: who holds an office of the module, not who got a
 * right. A route of such a screen needs the role. A teachers' role ({@see $teachersOnly}) is asked only for a staff
 * member paired with a teacher: the rule does not run for the others.
 */
final readonly class Role
{
    /**
     * @param class-string<RoleRule> $rule
     */
    public function __construct(public string $key, public string $rule, public bool $teachersOnly = false)
    {
        if (preg_match('/^[a-z][a-z0-9_]{1,63}$/', $key) !== 1) {
            throw new InvalidRegistration("A role key is lower-case letters, digits and _: $key");
        }
    }
}
