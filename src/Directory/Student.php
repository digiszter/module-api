<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Directory;

/**
 * A student as a module sees it ({@see StudentDirectory}): the student's id (the school's own student identifier, the
 * key a module stores), the full name (family name first), the given names (for a greeting), and the class of the
 * current school year: its code (`10a`), its label (`10.A`) and its grade (10). A student without a class this year
 * (a graduate, one who left) has an empty class code and label and grade 0. `email`: the student's school address (the
 * stored one, or the one formed from the id by the school's pattern); empty where the directory does not tell it.
 */
final readonly class Student
{
    public function __construct(
        public string $id,
        public string $name,
        public string $givenNames = '',
        public string $classCode = '',
        public string $classLabel = '',
        public int $grade = 0,
        public string $email = '',
    ) {
    }

    public function hasClass(): bool
    {
        return $this->classCode !== '';
    }
}
