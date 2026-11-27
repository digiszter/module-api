<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/**
 * The school's room registry (a port of the host). A module stores a room by its name; the host rewrites the stored
 * name when the registry renames the room ({@see \SchoolOs\ModuleApi\Registrar::roomNameReference()}). The staff pick a
 * room with the host's picker ({@see \SchoolOs\ModuleApi\View\View::roomPicker()}), which may offer a new room too.
 */
interface Rooms
{
    /** The picker's value for a new room ({@see \SchoolOs\ModuleApi\View\View::roomPicker()}): its name comes in the field `<name>_uj`. */
    public const NEW = '__uj';

    /**
     * The active rooms, ordered by floor and name.
     *
     * @return list<Room>
     */
    public function all(): array;

    /**
     * A room picked in the host's picker: the registry's current name of it (an old spelling becomes the current name),
     * a name the registry does not know is recorded as a new room. '' when nothing was picked.
     *
     * @param array<string,mixed> $fields the submitted form's fields
     */
    public function picked(array $fields, string $field): string;
}
