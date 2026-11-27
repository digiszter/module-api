<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Directory;

/**
 * A parent (or another guardian) of the school's parent registry as a module sees it ({@see ParentDirectory}): the
 * registry's id (the key a module stores), the name and the e-mail address ('' when the registry has none).
 */
final readonly class Guardian
{
    public function __construct(public int $id, public string $name, public string $email = '')
    {
    }
}
