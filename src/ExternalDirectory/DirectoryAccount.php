<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalDirectory;

use DateTimeImmutable;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * A user account of the outside directory, as the provider read it.
 *
 * `$id` is the provider's stable, opaque id of the account: the only thing that identifies it for good (a write names
 * the account by it). The address (`$address`, the primary one, and `$aliases`) only finds it: an address may be given
 * to another account later, so the host never treats it as the account's identity, nor alone as a grant.
 *
 * `$suspended`: the account cannot log in. `$admin`: an administrator of the directory (the host never writes it).
 * `$guest`: an account whose home is another organisation (a cross-tenant guest): the provider lists it, but it is not
 * the institution's. `$created`: when the account was made (null: not known).
 */
final readonly class DirectoryAccount
{
    /** The shape of an id: 1-255 printable ASCII characters, no space. */
    public const ID = '/^[\x21-\x7E]{1,255}$/';

    public string $address;

    /** @var list<string> */
    public array $aliases;

    /** @param list<string> $aliases */
    public function __construct(
        public string $id,
        string $address,
        public string $givenName = '',
        public string $familyName = '',
        public string $displayName = '',
        array $aliases = [],
        public bool $suspended = false,
        public bool $admin = false,
        public bool $guest = false,
        public ?DateTimeImmutable $created = null,
    ) {
        if (preg_match(self::ID, $id) !== 1) {
            throw new InvalidInput('A címtárfiók azonosítója 1–255 nyomtatható ASCII-karakter, szóköz nélkül.');
        }
        $this->address = DirectoryAddress::normalise($address, 'A címtárfiók címe');
        $normalised = [];
        foreach ($aliases as $alias) {
            $alias = DirectoryAddress::normalise($alias, 'A címtárfiók másik címe');
            if ($alias !== $this->address && !in_array($alias, $normalised, true)) {
                $normalised[] = $alias;
            }
        }
        $this->aliases = $normalised;
    }

    /**
     * Every address that finds it: the primary one first.
     *
     * @return list<string>
     */
    public function addresses(): array
    {
        return [$this->address, ...$this->aliases];
    }

    /** The name to show: the display name, or the given and family names, or the address. */
    public function name(): string
    {
        $name = trim($this->displayName) !== '' ? trim($this->displayName) : trim($this->familyName.' '.$this->givenName);
        return $name !== '' ? $name : $this->address;
    }
}
