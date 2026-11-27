<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

/**
 * An account's role in the module's data ({@see AccessSource}): the account, the role's kind (the one registered), its
 * label, its objects (shown in alphabetical order, e.g. „3 tevékenység”) and the screen where it is managed.
 */
final readonly class AccessEntry
{
    /** @param list<string> $items */
    public function __construct(public int $accountId, public string $kind, public string $label, public array $items, public string $url)
    {
    }
}
