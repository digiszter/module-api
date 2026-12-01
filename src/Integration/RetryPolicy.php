<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A bounded retry (D-24): at most `$attempts` tries in all, waiting `$baseDelay` seconds doubled after each try, never
 * more than `$maxDelay`. Only a transient outcome is tried again; a Retry-After is honoured (never sooner), and one
 * longer than `$maxDelay` ends the tries (the next run picks it up). An uncertain outcome is never tried again blindly.
 */
final readonly class RetryPolicy
{
    public function __construct(public int $attempts = 3, public int $baseDelay = 5, public int $maxDelay = 300)
    {
        if ($attempts < 1 || $attempts > 10) {
            throw new InvalidRegistration('A retry policy makes 1 to 10 attempts');
        }
        if ($baseDelay < 1 || $maxDelay < $baseDelay || $maxDelay > 86400) {
            throw new InvalidRegistration('A retry policy waits 1 second to a day, the base no longer than the maximum');
        }
    }

    /**
     * The seconds to wait before the next try after `$attempt` (1: the first) ended with `$outcome`; null: no more tries.
     */
    public function delay(Outcome $outcome, int $attempt): ?int
    {
        if (!$outcome->retryable() || $attempt >= $this->attempts) {
            return null;
        }
        $backoff = (int) min($this->maxDelay, $this->baseDelay * 2 ** max(0, $attempt - 1));
        $delay = max($backoff, $outcome->retryAfter ?? 0);
        return $delay > $this->maxDelay ? null : $delay;
    }
}
