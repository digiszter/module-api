<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * A child of the parent on the parent portal ({@see ParentVisitor::$children}): the school's student id, the name, and
 * the class of the current school year (its label and its grade; empty and 0 without a class).
 */
final readonly class Child
{
    public function __construct(public string $studentId, public string $name, public string $classLabel = '', public int $grade = 0)
    {
    }
}
