<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Directory;

/**
 * The installation's staff user accounts (port), by their ids: a module keeps only the account id in its own tables and
 * asks here for what it shows (no join on the host's tables). Unknown ids and ids ≤ 0 are left out of every answer.
 */
interface StaffDirectory
{
    /**
     * The display names of accounts (active or not), in the installation's name order (titles do not count), then by
     * id.
     *
     * @param list<int> $ids
     * @return array<int,string> id → name
     */
    public function names(array $ids): array;

    /**
     * The active accounts, in name order: the choices of a user picker.
     *
     * @return list<StaffMember>
     */
    public function active(): array;

    /**
     * The accounts of the ids that are active and have an e-mail address, by id.
     *
     * @param list<int> $ids
     * @return list<StaffMember>
     */
    public function reachable(array $ids): array;
}
