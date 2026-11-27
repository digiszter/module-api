<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Data;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * The seats a student's rows hold ({@see StudentData::$seats}): each row of the student data's table takes a seat of the
 * item its `$key` column names, a row of the manifest table `$table` (the same column name), counted in its `$free`
 * column out of its `$capacity` ({@see Seats}). A deleted row's seat goes back, never above the capacity.
 */
final readonly class StudentSeats
{
    public function __construct(public string $table, public string $key, public string $free = 'szabad', public string $capacity = 'keret')
    {
        foreach ([$table, $key, $free, $capacity] as $name) {
            if (preg_match('/^[a-z][a-z0-9_]{0,63}$/', $name) !== 1) {
                throw new InvalidRegistration("A table's or column's name is lower-case letters, digits and _: $name");
            }
        }
    }
}
