<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

/**
 * The login of a kiosk's visitor with a code sent by e-mail (port; a kiosk request only): the host keeps the session
 * (the kiosk's, {@see Kiosk::$session}), the codes (four digits, valid for 15 minutes, a few tries), the brakes (per
 * address and session, per network address, per subject) and their security log; the module knows its subjects (who
 * an address belongs to) and sends the code ({@see \SchoolOs\ModuleApi\Notification\DirectMailer::send()}).
 *
 * The answer never tells whether an address is known: for an unknown address, a subject whose login is paused and one
 * over its hourly limit the request is {@see CodeRequest::SENT_NONE}, and the module answers exactly as when it sends
 * the code. The host answers the visitor before any letter goes out, so the time of the answer tells nothing either.
 */
interface CodeLogin
{
    /**
     * Asks a code for an address. `$subjectOf` gives the subject the address belongs to (null: nobody); it is asked only
     * when the request is not refused before (a blocked network address, a too early new request of the address).
     *
     * @param \Closure(string):?string $subjectOf
     */
    public function request(string $email, \Closure $subjectOf): CodeRequest;

    /** Logs in with a code: the subject of the address whose code it is. */
    public function verify(string $code): CodeCheck;

    /** The subject logged in on this session; null: nobody. */
    public function subject(): ?string;

    /** Ends the session's login (and forgets a pending code). */
    public function logout(): void;
}
