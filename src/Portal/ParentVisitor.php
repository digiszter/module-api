<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * The parent on the parent portal: their id in the school's parent registry (as {@see \SchoolOs\ModuleApi\Directory\Guardian::$id}),
 * the name to show, their main e-mail address ('' while they have none), the name to greet them by, and the children
 * of the current school year they may act for, in the student list's order. Nothing else of the parent record: a
 * module that needs more asks a port for it.
 */
final readonly class ParentVisitor
{
    /**
     * @param list<Child> $children
     */
    public function __construct(
        public int $id,
        public string $name,
        public string $email,
        public string $greetingName = '',
        public array $children = [],
    ) {
    }

    /** One of their children by the school's student id; null: not a child they may act for. */
    public function child(string $studentId): ?Child
    {
        foreach ($this->children as $child) {
            if ($child->studentId === $studentId) {
                return $child;
            }
        }
        return null;
    }
}
