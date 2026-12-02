<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalDirectory;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * An address of the directory (an account's, an alias, a group's or a member's): an e-mail address, compared without
 * case. It finds an account or a group; it never identifies one for good (an address can be given to another account
 * later): that is the provider's id ({@see DirectoryAccount::$id}).
 */
final class DirectoryAddress
{
    /** The address trimmed and in lower case; refused if it is no e-mail address. */
    public static function normalise(string $address, string $what = 'A címtár címe'): string
    {
        $address = strtolower(trim($address));
        if (strlen($address) > 254 || filter_var($address, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidInput("$what egy e-mail-cím.");
        }
        return $address;
    }

    /** The domain of an address (after its @), in lower case. */
    public static function domain(string $address): string
    {
        $at = strrpos($address, '@');
        return $at === false ? '' : strtolower(substr($address, $at + 1));
    }
}
