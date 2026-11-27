<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * A kind of a room booking's participants the module gives ({@see \SchoolOs\ModuleApi\Registrar::bookingParticipants()}):
 * e.g. the students signed up for one of its activities. The booking stores the kind and the key; the room booking
 * offers the choices with their headcount, names the stored ones, and while an approved booking's students have lessons
 * in its time, it makes their absence of it (a live group: always the current members).
 */
interface BookingParticipantSource
{
    /** The kind's short, fixed name (stored), e.g. `tevekenyseg`. */
    public function kind(): string;

    /** The kind's label in the picker, e.g. „Szeretetszolgálat”. */
    public function label(): string;

    /** @return list<ParticipantChoice> the ones one may choose now, with their headcount */
    public function choices(): array;

    /**
     * The names and headcounts of the keys (also of those one may no longer choose, while they exist; others are missing).
     *
     * @param list<string> $keys
     * @return array<string,ParticipantChoice>
     */
    public function describe(array $keys): array;

    /** @return list<string> the members' student ids (empty for one that is gone) */
    public function students(string $key): array;
}
