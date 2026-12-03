<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

/**
 * Letters to the students (a port of the host): by e-mail and as a push notification of the student portal, as the
 * student's subscription to the channel says ({@see StudentChannel}; {@see GENERAL}: the school's news, always on). The
 * module's live mail switch holds: while it is off, the letter goes to the module's test address only.
 */
interface StudentNotifier
{
    /** The general channel (the school's news; it cannot be switched off). */
    public const GENERAL = 'altalanos';

    /** Sends the letter to the student on the channel (the module's own, or {@see GENERAL}); true if anything went out. */
    public function deliver(string $studentId, string $channel, StudentLetter $letter): bool;

    /** The student portal's address of a path (`/notes` → `https://…/notes`), for a link in a letter. */
    public function portalUrl(string $path): string;
}
