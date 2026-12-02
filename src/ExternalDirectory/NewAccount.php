<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalDirectory;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * An account the host asks the directory to make ({@see DirectoryProvider::create()}): its primary address and names.
 * Who gets an account, and with what address, is the host's institutional rule, never the provider's. The first
 * password is given with the call, and the account has to change it at its first login.
 */
final readonly class NewAccount
{
    public string $address;

    public function __construct(string $address, public string $familyName, public string $givenName)
    {
        $this->address = DirectoryAddress::normalise($address, 'Az új fiók címe');
        if (trim($familyName) === '' || trim($givenName) === '' || mb_strlen($familyName) > 60 || mb_strlen($givenName) > 60) {
            throw new InvalidInput('Az új fióknak van vezeték- és utóneve (legfeljebb 60 karakter).');
        }
    }
}
