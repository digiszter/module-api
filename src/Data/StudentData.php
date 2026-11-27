<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Data;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A table of the manifest with rows of students ({@see \SchoolOs\ModuleApi\Registrar::studentData()}): the column that
 * holds the student's id and the table's label in the data owner's lists. When a student's data is deleted (a graduate
 * after the retention deadline, a request), the host deletes the student's rows of the table, the module switched off
 * too, and lists them for the student's data request. When each row holds a seat of an item ({@see StudentSeats}), the
 * host gives the deleted rows' seats back in the same transaction.
 */
final readonly class StudentData
{
    public function __construct(public string $table, public string $column, public string $label, public ?StudentSeats $seats = null)
    {
        foreach ([$table, $column] as $name) {
            if (preg_match('/^[a-z][a-z0-9_]{0,63}$/', $name) !== 1) {
                throw new InvalidRegistration("A table's or column's name is lower-case letters, digits and _: $name");
            }
        }
        if (trim($label) === '') {
            throw new InvalidRegistration("The student data of $table needs a label");
        }
    }
}
