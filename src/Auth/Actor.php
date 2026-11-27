<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Auth;

/**
 * Who acts in this request (port): the logged-in staff user in the staff application, nobody in a scheduled job or on
 * the portal (the portal's student is the {@see \SchoolOs\ModuleApi\Portal\Visitor}).
 */
interface Actor
{
    public function isLoggedIn(): bool;

    /** The user's id, or null when nobody is logged in. */
    public function id(): ?int;

    /** The user's display name ('' when nobody is logged in). */
    public function name(): string;

    /**
     * The teacher the user is in the school's teacher registry ({@see \SchoolOs\ModuleApi\Directory\Teacher::$id}), or
     * null: nobody logged in, or a staff member who teaches no lessons.
     */
    public function teacherId(): ?string;

    /** Whether the user has the right (a screen's `<key>_o`/`<key>_i` or an action right). */
    public function can(string $right): bool;
}
