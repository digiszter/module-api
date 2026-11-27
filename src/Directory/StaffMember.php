<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Directory;

/** A staff user account as a module sees it ({@see StaffDirectory}): its id, display name, e-mail and salutation. */
final readonly class StaffMember
{
    public function __construct(
        public int $id,
        public string $name,
        public string $email = '',
        public string $salutation = '',
    ) {
    }
}
