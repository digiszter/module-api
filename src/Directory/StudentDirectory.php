<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Directory;

/**
 * The school's students, read-only, as of the current school year (a port of the host). A module keeps a student's id
 * in its own tables and asks the directory for the rest; it never reads the host's tables. The lists come in one step
 * (a whole grade range, every student by id), so a module pairs them with its own rows in PHP; they are ordered by name
 * in the school's language (the host's collation), and a module that sorts them otherwise keeps that order as the
 * tie-break.
 */
interface StudentDirectory
{
    /** The current school year (`2026/2027`), or '' when the host has none set up. */
    public function schoolYear(): string;

    /**
     * The students in a class of the current school year in the grades (every grade: `[]`), ordered by name.
     *
     * @param list<int> $grades
     * @return list<Student>
     */
    public function inGrades(array $grades = []): array;

    /**
     * Every student the host knows, with or without a class this year (a graduate's name still shows on an old row),
     * ordered by name.
     *
     * @return list<Student>
     */
    public function everyone(): array;

    /**
     * The students of these ids (an unknown id is missing), by id.
     *
     * @param list<string> $ids
     * @return array<string,Student>
     */
    public function byIds(array $ids): array;

    /** One student, or null when the id is unknown. */
    public function find(string $id): ?Student;

    /**
     * The class codes of the current school year in the grades (every grade: `[]`), in natural order (`9a`, `9b`, `10a`).
     *
     * @param list<int> $grades
     * @return list<string>
     */
    public function classes(array $grades = []): array;

    /**
     * The classes of the current school year a teacher is the homeroom teacher of (the teacher's id, {@see Teacher}).
     *
     * @return list<string> class codes
     */
    public function homeroomClasses(string $teacherId): array;

    /** A class code's label: `10a` → `10.A` ('' stays ''). */
    public function classLabel(string $classCode): string;

    /** The class code a search text names (`10.a`, `10 A`, `10a`), or null when it names none. */
    public function classOfSearch(string $text): ?string;

    /** The name to greet a student with, from the given names (the first of them). */
    public function greetingName(string $givenNames): string;
}
