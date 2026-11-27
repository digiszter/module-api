<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Directory;

/**
 * A teacher of the school's teacher registry ({@see TeacherDirectory}): the teacher's id (the registry's key, what a
 * module stores; the timetable's short code), the name, the staff account paired with the teacher (null: none yet), and the
 * teacher's e-mail address: the paired account's, else the one the registry keeps ('' without one).
 */
final readonly class Teacher
{
    public function __construct(public string $id, public string $name, public ?int $accountId = null, public string $email = '')
    {
    }
}
