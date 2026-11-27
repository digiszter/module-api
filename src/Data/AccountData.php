<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Data;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * The module's account references: a handler that forgets an account's rows when it is deleted, and the tables that keep
 * the account's id on purpose (table → why, e.g. a financial record), so the host knows every table of the manifest that
 * refers to an account is handled.
 */
final readonly class AccountData
{
    /**
     * @param class-string<AccountDataHandler>|null $handler
     * @param array<string,string> $kept table → why it keeps the account's id
     */
    public function __construct(public ?string $handler = null, public array $kept = [])
    {
        foreach ($kept as $table => $why) {
            if (preg_match('/^[a-z][a-z0-9_]{0,63}$/', (string) $table) !== 1 || trim($why) === '') {
                throw new InvalidRegistration('A table keeping account ids is named, with the reason: '.$table);
            }
        }
    }
}
