<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

/**
 * What became of one message or call (D-24):
 *
 * - `accepted`: durably committed (an acknowledgement is given only after the commit);
 * - `duplicate`: the same external id was committed before; nothing happened again (also an acknowledgement);
 * - `transient`: not done, may be tried again (after `$retryAfter` seconds, if given);
 * - `permanent`: not done and never will be as it is (wrong input, refused): not retried;
 * - `uncertain`: it may or may not have happened (a timeout after sending): never retried blindly, reconciled first.
 *
 * `$reason` is a short text without a secret, an address or the payload: it goes into the audit log and the answer.
 */
final readonly class Outcome
{
    public const ACCEPTED = 'accepted';
    public const DUPLICATE = 'duplicate';
    public const TRANSIENT = 'transient';
    public const PERMANENT = 'permanent';
    public const UNCERTAIN = 'uncertain';

    private function __construct(
        public string $kind,
        public string $reason,
        public ?ExternalId $id,
        public ?int $retryAfter,
    ) {
        if (strlen($reason) > 200 || preg_match('/[\x00-\x1F]/', $reason) === 1) {
            throw new \InvalidArgumentException('An outcome\'s reason is one short line');
        }
        if ($retryAfter !== null && ($retryAfter < 1 || $retryAfter > 86400)) {
            throw new \InvalidArgumentException('An outcome\'s retry-after is 1 to 86400 seconds');
        }
    }

    public static function accepted(?ExternalId $id = null): self
    {
        return new self(self::ACCEPTED, '', $id, null);
    }

    public static function duplicate(?ExternalId $id = null): self
    {
        return new self(self::DUPLICATE, '', $id, null);
    }

    public static function transient(string $reason, ?int $retryAfter = null, ?ExternalId $id = null): self
    {
        return new self(self::TRANSIENT, $reason, $id, $retryAfter);
    }

    public static function permanent(string $reason, ?ExternalId $id = null): self
    {
        return new self(self::PERMANENT, $reason, $id, null);
    }

    public static function uncertain(string $reason, ?ExternalId $id = null): self
    {
        return new self(self::UNCERTAIN, $reason, $id, null);
    }

    /** Committed, now or before: the sender may forget it. */
    public function acknowledged(): bool
    {
        return $this->kind === self::ACCEPTED || $this->kind === self::DUPLICATE;
    }

    /** Only a transient outcome is tried again ({@see RetryPolicy}). */
    public function retryable(): bool
    {
        return $this->kind === self::TRANSIENT;
    }

    /** The same outcome for another message's id. */
    public function for(ExternalId $id): self
    {
        return new self($this->kind, $this->reason, $id, $this->retryAfter);
    }
}
