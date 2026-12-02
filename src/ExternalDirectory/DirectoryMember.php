<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalDirectory;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * A direct member of a group ({@see DirectoryProvider::members()}): its address, its kind — an account of the
 * organisation (`account`, with its id), a group nested in it (`group`, with its id), or an outside address
 * (`external`, no id) — and, for an account, whether it is a cross-tenant guest.
 */
final readonly class DirectoryMember
{
    public const ACCOUNT = 'account';
    public const GROUP = 'group';
    public const EXTERNAL = 'external';

    public string $address;

    public function __construct(string $address, public string $kind = self::ACCOUNT, public ?string $id = null, public bool $guest = false)
    {
        $this->address = DirectoryAddress::normalise($address, 'A csoport tagja');
        if (!in_array($kind, [self::ACCOUNT, self::GROUP, self::EXTERNAL], true)) {
            throw new InvalidInput("A tag fajtája account, group vagy external: $kind");
        }
        if ($id !== null && preg_match(DirectoryAccount::ID, $id) !== 1) {
            throw new InvalidInput('A tag azonosítója 1–255 nyomtatható ASCII-karakter, szóköz nélkül.');
        }
    }
}
