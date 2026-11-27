<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Data;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A column of a manifest table that holds a host registry's key (a teacher's id, a room's name;
 * {@see \SchoolOs\ModuleApi\Registrar::teacherReference()}): when the registry renames or merges the key, the host
 * rewrites the column too.
 */
final readonly class Reference
{
    public function __construct(public string $table, public string $column)
    {
        foreach ([$table, $column] as $name) {
            if (preg_match('/^[a-z][a-z0-9_]{0,63}$/', $name) !== 1) {
                throw new InvalidRegistration("A table's or column's name is lower-case letters, digits and _: $name");
            }
        }
    }
}
