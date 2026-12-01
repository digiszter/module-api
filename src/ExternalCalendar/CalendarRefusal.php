<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalCalendar;

/**
 * The calendar refused a call for a reason the host acts on (not a transport fault, that is an
 * {@see \SchoolOs\ModuleApi\Integration\OutboundFailure}): `$reason` says which, the message says it in a sentence (no
 * secret, no event content).
 */
final class CalendarRefusal extends \RuntimeException
{
    /** The event's version changed since it was read: read it again, never overwrite blindly. */
    public const CONFLICT = 'conflict';

    /** The event is no more in this calendar (moved to another one, or deleted for good): it is not written again. */
    public const GONE = 'gone';

    /** Not allowed: a calendar outside the installation's allowed ones, or an event of another owner or a foreign one. */
    public const FORBIDDEN = 'forbidden';

    /** The changes' cursor expired: start again without one. */
    public const CURSOR_EXPIRED = 'cursor_expired';

    /** A capability the provider does not offer. */
    public const UNSUPPORTED = 'unsupported';

    public const REASONS = [self::CONFLICT, self::GONE, self::FORBIDDEN, self::CURSOR_EXPIRED, self::UNSUPPORTED];

    public function __construct(public readonly string $reason, string $message = '')
    {
        if (!in_array($reason, self::REASONS, true)) {
            throw new \InvalidArgumentException("Unknown calendar refusal: $reason");
        }
        parent::__construct($message === '' ? $reason : $reason.': '.$message);
    }
}
