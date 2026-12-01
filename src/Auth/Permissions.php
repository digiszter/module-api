<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

/**
 * The installation's effective rights, read-only (port, D-26): the host's one rule (an account's own rights, its roles'
 * and the roles of the positions it holds now, a substitute only the rights its substitution lists), the same one the
 * logged-in user's {@see Actor::can()} follows, for any account and in a scope. The scope is the institution (null) or
 * an organisational unit's id: a unit's right is neither the institution's nor another unit's, and a unit above gives
 * nothing in it. An inactive or unknown account has no right.
 *
 * It answers for the module's own rights only (its screens' and main modules' rights): another right is never held
 * (false, no one; fail closed). There is nothing to write: the module gives no right, it proposes bundles
 * ({@see PermissionBundle}) the admin approves.
 */
interface Permissions
{
    /** Whether the account has the right in the scope (null: the institution). */
    public function allows(int $accountId, string $right, ?int $unit = null): bool;

    /**
     * The active accounts that have the right in the scope (null: the institution), in id order.
     *
     * @return list<int>
     */
    public function holders(string $right, ?int $unit = null): array;

    /**
     * The organisational units in which the account has the right (not the institution), in id order.
     *
     * @return list<int>
     */
    public function units(int $accountId, string $right): array;
}
