<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

/**
 * The roles the module's data gives staff accounts, for the host's user list ({@see \SchoolOs\ModuleApi\Registrar::accessSource()}):
 * e.g. the mentors of its activities, each with the objects of the role.
 */
interface AccessSource
{
    /**
     * @param array<string,int> $accountOf the teachers paired with an account: teacher id → account id
     * @return list<AccessEntry> one entry per account and role
     */
    public function access(array $accountOf): array;
}
