<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * The student on the portal: their stable id (the school's student id), the name to show, their e-mail address, the
 * name to greet them by (their first given name, as the frame's header does), and their class of the current school
 * year (its code, its label and its grade; empty and 0 without a class). Nothing else of the student record: a module
 * that needs more asks a port for it.
 */
final readonly class Visitor
{
    public function __construct(
        public string $id,
        public string $name,
        public string $email,
        public string $greetingName = '',
        public string $classCode = '',
        public string $classLabel = '',
        public int $grade = 0,
    ) {
    }
}
