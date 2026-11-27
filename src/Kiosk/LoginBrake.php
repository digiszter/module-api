<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

/**
 * The brake of a kiosk's own login (port; a kiosk request only), for a kiosk whose visitors log in without a code (an id
 * and a birth date): the host's brakes per network address and per subject under the kiosk's usage key
 * ({@see Kiosk::$usage}), as for the e-mail code login. The module records a failed try on the subject the visitor typed,
 * whether it exists or not, so a refusal tells nothing about it either.
 */
interface LoginBrake
{
    /** Whether a login of the subject from this visitor's address is refused now (too many failed tries). */
    public function blocked(string $subject): bool;

    /** A failed try of the subject from this visitor's address (and its line in the security log). */
    public function failed(string $subject, string $reason): void;
}
