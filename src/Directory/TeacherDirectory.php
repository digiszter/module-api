<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Directory;

/**
 * The school's teacher registry, read-only (a port of the host): the teachers by their registry id. A module stores the
 * teacher's id ({@see Teacher::$id}) and asks for the name and the account here; a stored id the registry renames or
 * merges is rewritten by the host ({@see \SchoolOs\ModuleApi\Registrar::teacherReference()}).
 */
interface TeacherDirectory
{
    /**
     * The teachers one may choose now (the current staff), ordered by name, and those of `$keep` too (a stored choice
     * stays on the list after the teacher left).
     *
     * @param list<string> $keep
     * @return list<Teacher>
     */
    public function selectable(array $keep = []): array;

    /**
     * The teachers of these ids (an unknown id is missing), by id.
     *
     * @param list<string> $ids
     * @return array<string,Teacher>
     */
    public function byIds(array $ids): array;

    /** One teacher, or null when the id is unknown. */
    public function find(string $id): ?Teacher;

    /**
     * The ids of the teachers of a subject (`matematika`, `magyar`: the registry's subject key, lower case): those who
     * teach it by the timetable and those it was given to by hand.
     *
     * @return list<string>
     */
    public function teachersOfSubject(string $subject): array;
}
