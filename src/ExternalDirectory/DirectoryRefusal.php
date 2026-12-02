<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalDirectory;

/**
 * The directory refused a call for a reason the host acts on (not a transport fault, that is an
 * {@see \SchoolOs\ModuleApi\Integration\OutboundFailure}): `$reason` says which, the message says it in a sentence (no
 * secret, no password, no personal data beyond the address the host gave).
 */
final class DirectoryRefusal extends \RuntimeException
{
    /** The address is taken (by an account, an alias or a group): the existing one is never taken over by a create. */
    public const EXISTS = 'exists';

    /** No account or group of that id any more (deleted, or the id is unknown): it is not written again. */
    public const GONE = 'gone';

    /** Not allowed: an address outside the provider's own organisation, or an object its installation may not write. */
    public const FORBIDDEN = 'forbidden';

    /** A protected account (an administrator of the directory, or one the provider protects): never written. */
    public const PROTECTED = 'protected';

    /** A capability the provider does not offer, or an operation it cannot do (e.g. no password of its own). */
    public const UNSUPPORTED = 'unsupported';

    public const REASONS = [self::EXISTS, self::GONE, self::FORBIDDEN, self::PROTECTED, self::UNSUPPORTED];

    public function __construct(public readonly string $reason, string $message = '')
    {
        if (!in_array($reason, self::REASONS, true)) {
            throw new \InvalidArgumentException("Unknown directory refusal: $reason");
        }
        parent::__construct($message === '' ? $reason : $reason.': '.$message);
    }
}
