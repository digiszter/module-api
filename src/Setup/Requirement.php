<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Setup;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * Something the module needs set up to work (its officers, an address…): a key (unique in the installation; start it
 * with the module's name), a label, its check, where to set it (a few words for the setup page) and the screen that sets
 * it. The setup page of the installation lists it while the module is switched on.
 */
final readonly class Requirement
{
    /**
     * @param class-string<RequirementCheck> $check
     */
    public function __construct(
        public string $key,
        public string $label,
        public string $check,
        public string $where,
        public ?string $screen = null,
    ) {
        if (preg_match('/^[a-z][a-z0-9_]{1,63}$/', $key) !== 1) {
            throw new InvalidRegistration("A setup requirement's key is lower-case letters, digits and _: $key");
        }
        if (trim($label) === '' || trim($where) === '') {
            throw new InvalidRegistration("The setup requirement $key needs a label and where it is set");
        }
    }
}
