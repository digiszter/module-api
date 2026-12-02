<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalDirectory;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * A group (a mailing list) of the outside directory: its address, name and description, its other addresses, the
 * provider's id (null for one the host is about to create), and whether addresses outside the organisation may be its
 * members (`$externalMembers`; null: not known, or the provider has no such setting).
 */
final readonly class DirectoryGroup
{
    public string $address;

    /** @var list<string> */
    public array $aliases;

    /** @param list<string> $aliases */
    public function __construct(
        string $address,
        public string $name = '',
        public string $description = '',
        array $aliases = [],
        public ?string $id = null,
        public ?bool $externalMembers = null,
    ) {
        $this->address = DirectoryAddress::normalise($address, 'A csoport címe');
        if ($id !== null && preg_match(DirectoryAccount::ID, $id) !== 1) {
            throw new InvalidInput('A csoport azonosítója 1–255 nyomtatható ASCII-karakter, szóköz nélkül.');
        }
        if (mb_strlen($name) > 255 || mb_strlen($description) > 4096) {
            throw new InvalidInput('A csoport neve legfeljebb 255, a leírása legfeljebb 4096 karakter.');
        }
        $normalised = [];
        foreach ($aliases as $alias) {
            $alias = DirectoryAddress::normalise($alias, 'A csoport másik címe');
            if ($alias !== $this->address && !in_array($alias, $normalised, true)) {
                $normalised[] = $alias;
            }
        }
        $this->aliases = $normalised;
    }
}
