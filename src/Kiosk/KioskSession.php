<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

/**
 * The kiosk visitor's session (port; a kiosk request only): the module's own values in the kiosk's session
 * ({@see Kiosk::$session}), a form token against cross-site posts, a new session id at a login and a logout, and the
 * visitor's network address. A kiosk whose visitors log in without a code (an id and a birth date) keeps its login here;
 * the e-mail code login keeps its own ({@see CodeLogin}).
 */
interface KioskSession
{
    /** A value the module stored (null: none). */
    public function get(string $key): mixed;

    /**
     * Stores a value for this visitor (a scalar or an array of them; null removes it).
     *
     * @param scalar|array<array-key,mixed>|null $value
     */
    public function set(string $key, mixed $value): void;

    /** A new session id with the values kept (at a login and a logout, against a fixed session). */
    public function renew(): void;

    /** The session's form token (the same within the session): a hidden field of every form that posts. */
    public function csrfToken(): string;

    /** Whether a posted form token is the session's. */
    public function validCsrf(string $token): bool;

    /** The visitor's network address (IPv4 or IPv6), as the host's own logs record it. */
    public function clientAddress(): string;
}
