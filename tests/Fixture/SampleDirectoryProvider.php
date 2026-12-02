<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests\Fixture;

use SchoolOs\ModuleApi\ExternalDirectory\DirectoryAccount;
use SchoolOs\ModuleApi\ExternalDirectory\DirectoryGroup;
use SchoolOs\ModuleApi\ExternalDirectory\DirectoryProvider;
use SchoolOs\ModuleApi\ExternalDirectory\DirectoryRefusal;
use SchoolOs\ModuleApi\ExternalDirectory\NewAccount;

/** A vendor's in-process adapter of `core.directory` (the tests' sample): a read-only directory with no accounts. */
final class SampleDirectoryProvider implements DirectoryProvider
{
    public function account(string $address): ?DirectoryAccount
    {
        return null;
    }

    public function accountById(string $id): ?DirectoryAccount
    {
        return null;
    }

    public function search(string $text, int $limit): array
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function create(NewAccount $account, #[\SensitiveParameter] string $password): DirectoryAccount
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function suspend(DirectoryAccount $account): DirectoryAccount
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function reactivate(DirectoryAccount $account): DirectoryAccount
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function resetPassword(DirectoryAccount $account, #[\SensitiveParameter] string $password, bool $changeAtNextLogin = true): void
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function delete(DirectoryAccount $account): void
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function group(string $address): ?DirectoryGroup
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function members(DirectoryGroup $group): array
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function createGroup(DirectoryGroup $group): DirectoryGroup
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function updateGroup(DirectoryGroup $group): DirectoryGroup
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function addMember(DirectoryGroup $group, string $address): bool
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }

    public function removeMember(DirectoryGroup $group, string $address): bool
    {
        throw new DirectoryRefusal(DirectoryRefusal::UNSUPPORTED);
    }
}
