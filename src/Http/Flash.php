<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Http;

/**
 * A message for the user's next page (port): a staff request puts it before it redirects, the page it redirects to takes
 * it (once), as a toast cannot outlive the redirect. Kept in the user's session under the module's code and the key.
 */
interface Flash
{
    /** Keeps the message for the next page (a later one replaces it). */
    public function put(string $key, string $message): void;

    /** The kept message, forgotten as it is read ('' when there is none). */
    public function pull(string $key): string;
}
