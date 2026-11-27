<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Data;

/**
 * What happens to the module's rows of a user account when the account is deleted ({@see AccountData}). The host runs
 * every module's handler in the deletion's transaction, before the account row goes.
 */
interface AccountDataHandler
{
    /**
     * The module's tables whose account references this handler removes or releases.
     *
     * @return list<string>
     */
    public function tables(): array;

    /** Removes or releases the account's rows (the account row still exists). */
    public function forget(int $accountId): void;
}
