<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Directory;

/**
 * The school's parent registry, read-only (a port of the host): the parents and their links to the students of the
 * {@see StudentDirectory} (a student's id). A module keeps a parent's id in its own tables and asks the registry for
 * the rest; it never reads the host's tables. The lists come in one step, ordered by name in the school's language (the
 * host's collation, titles such as „dr.” not counted).
 */
interface ParentDirectory
{
    /** One parent, or null when the id is unknown. */
    public function find(int $id): ?Guardian;

    /**
     * The parents of these ids (an unknown id is missing), ordered by name.
     *
     * @param list<int> $ids
     * @return list<Guardian>
     */
    public function byIds(array $ids): array;

    /**
     * The parent of an e-mail address (compared as the registry stores addresses) who has a child in a class of the
     * current school year in the grades (every grade: `[]`); null: nobody (an unknown address, or no such child).
     *
     * @param list<int> $grades
     */
    public function withChildInGrades(string $email, array $grades = []): ?Guardian;

    /**
     * The parents of these students, by the student's id (a student without a parent is missing): the mother, the
     * father, then the other guardians, each by name.
     *
     * @param list<string> $studentIds
     * @return array<string,list<Guardian>>
     */
    public function ofStudents(array $studentIds): array;

    /**
     * The children of these parents, by the parent's id (a parent without a child is missing): the students' ids, any
     * class or none ({@see StudentDirectory::byIds()} gives the rest).
     *
     * @param list<int> $parentIds
     * @return array<int,list<string>>
     */
    public function childrenOf(array $parentIds): array;
}
