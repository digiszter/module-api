<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalDirectory;

/**
 * The port of the core function `core.directory` (D-24, #1942): the institution's outside directory of accounts and
 * groups (its lifecycle: read, create, suspend and reactivate, the password, delete; groups and their members),
 * vendor-neutral. The login's identity is not its business (OIDC, docs/sos/IDENTITY.md), nor the local permissions
 * (D-26): who gets an account, what address, what a group membership means are the host's institutional policy; the
 * provider only does what it is asked. In-process only: a module's adapter (`Registrar::integrationAdapter()` with this
 * function's id and version), bound by the installation per scope (`adapters.core.directory.<read|write|credentials>`,
 * each with its own credential). The rules: docs/sos/DIRECTORY.md.
 *
 * The provider's duties:
 * - an account is identified by its id ({@see DirectoryAccount::$id}): stable, never reused for another account. A
 *   write names the account by the id it was read with, never by an address; an id no more there is
 *   {@see DirectoryRefusal::GONE};
 * - it answers for its own organisation only: an account or group address outside it is not found by a read, and
 *   refused ({@see DirectoryRefusal::FORBIDDEN}) by a write before any request (an outside address may only be a
 *   member of a group that allows external members); a guest of another organisation is read with
 *   {@see DirectoryAccount::$guest} and never written;
 * - an administrator of the directory, or an account it protects, is read with {@see DirectoryAccount::$admin} and
 *   every write of it is {@see DirectoryRefusal::PROTECTED};
 * - {@see create()} never takes over an existing account or group: a taken address is {@see DirectoryRefusal::EXISTS};
 * - suspend, reactivate, a member's add and remove and a delete are idempotent (done already is no fault);
 * - a password is only passed through: never stored, logged or put into a message;
 * - a call that got no answer is an {@see \SchoolOs\ModuleApi\Integration\OutboundFailure}: `transient` (nothing
 *   happened), `permanent`, or `uncertain` (it may have happened: the host never repeats a create, a password or a
 *   delete blindly);
 * - a call of a capability it does not offer is {@see DirectoryRefusal::UNSUPPORTED}.
 */
interface DirectoryProvider
{
    /** The function's id. */
    public const FUNCTION = 'core.directory';

    /** The contract's version: what can break an adapter is a new major. */
    public const VERSION = '1.0';

    /** The optional capability: a search of accounts by a part of a name or address ({@see search()}). */
    public const SEARCH = 'search';

    /** The optional capability: an account's create, suspend and reactivate ({@see create()}, {@see suspend()}, {@see reactivate()}). */
    public const ACCOUNTS = 'accounts';

    /** The optional capability: a new password of an account ({@see resetPassword()}); not every directory keeps passwords. */
    public const CREDENTIALS = 'credentials';

    /** The optional capability: an account's delete ({@see delete()}), destructive. */
    public const DELETE = 'delete';

    /** The optional capability: a group and its direct members read ({@see group()}, {@see members()}). */
    public const GROUPS = 'groups';

    /** The optional capability: a group's create and change, and its members' add and remove. */
    public const GROUP_WRITE = 'group_write';

    /** Every capability of the function, in this order. */
    public const CAPABILITIES = [self::SEARCH, self::ACCOUNTS, self::CREDENTIALS, self::DELETE, self::GROUPS, self::GROUP_WRITE];

    /** The account an address finds (its primary address or an alias), or null. */
    public function account(string $address): ?DirectoryAccount;

    /** The account of the id, or null (deleted, or not this organisation's). */
    public function accountById(string $id): ?DirectoryAccount;

    /**
     * With {@see SEARCH}: at most `$limit` accounts whose name or address contains the text (without case).
     *
     * @return list<DirectoryAccount>
     * @throws DirectoryRefusal
     */
    public function search(string $text, int $limit): array;

    /**
     * With {@see ACCOUNTS}: makes the account, with the first password it has to change at its first login, and gives
     * it back with its id. A taken address is {@see DirectoryRefusal::EXISTS}.
     *
     * @throws DirectoryRefusal
     */
    public function create(NewAccount $account, #[\SensitiveParameter] string $password): DirectoryAccount;

    /**
     * With {@see ACCOUNTS}: the account (by its id) cannot log in any more; gives it back as stored.
     *
     * @throws DirectoryRefusal
     */
    public function suspend(DirectoryAccount $account): DirectoryAccount;

    /**
     * With {@see ACCOUNTS}: the suspended account (by its id) can log in again; gives it back as stored.
     *
     * @throws DirectoryRefusal
     */
    public function reactivate(DirectoryAccount $account): DirectoryAccount;

    /**
     * With {@see CREDENTIALS}: a new password of the account (by its id), to change at its next login (or not, with
     * `$changeAtNextLogin` false).
     *
     * @throws DirectoryRefusal
     */
    public function resetPassword(DirectoryAccount $account, #[\SensitiveParameter] string $password, bool $changeAtNextLogin = true): void;

    /**
     * With {@see DELETE}: deletes the account (by its id). An account already gone is no fault.
     *
     * @throws DirectoryRefusal
     */
    public function delete(DirectoryAccount $account): void;

    /**
     * With {@see GROUPS}: the group an address finds (its address or an alias), or null.
     *
     * @throws DirectoryRefusal
     */
    public function group(string $address): ?DirectoryGroup;

    /**
     * With {@see GROUPS}: the group's direct members (a member of a nested group only is not one of them).
     *
     * @return list<DirectoryMember>
     * @throws DirectoryRefusal
     */
    public function members(DirectoryGroup $group): array;

    /**
     * With {@see GROUP_WRITE}: makes the group (its address, name, description, and `externalMembers` if not null) and
     * gives it back with its id. A taken address is {@see DirectoryRefusal::EXISTS}.
     *
     * @throws DirectoryRefusal
     */
    public function createGroup(DirectoryGroup $group): DirectoryGroup;

    /**
     * With {@see GROUP_WRITE}: writes the group's name, description and (if not null) `externalMembers`; gives it back
     * as stored.
     *
     * @throws DirectoryRefusal
     */
    public function updateGroup(DirectoryGroup $group): DirectoryGroup;

    /**
     * With {@see GROUP_WRITE}: adds the address to the group as a direct member; false if it was one already.
     *
     * @throws DirectoryRefusal
     */
    public function addMember(DirectoryGroup $group, string $address): bool;

    /**
     * With {@see GROUP_WRITE}: removes the direct member of the address; false if it was none.
     *
     * @throws DirectoryRefusal
     */
    public function removeMember(DirectoryGroup $group, string $address): bool;
}
