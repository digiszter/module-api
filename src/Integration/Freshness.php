<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

/**
 * How fresh a function's data from its outside system is (D-24, D-23): its last successful exchange and how old it may
 * grow. `unknown` (never succeeded) is not healthy; a module keeps its own last success, the host keeps no health store.
 */
final readonly class Freshness
{
    public const FRESH = 'fresh';
    public const STALE = 'stale';
    public const UNKNOWN = 'unknown';

    public function __construct(public ?\DateTimeImmutable $lastSuccess, public int $maxAge)
    {
        if ($maxAge < 1) {
            throw new \InvalidArgumentException('A freshness limit is at least one second');
        }
    }

    public function state(\DateTimeImmutable $now): string
    {
        if ($this->lastSuccess === null) {
            return self::UNKNOWN;
        }
        return $now->getTimestamp() - $this->lastSuccess->getTimestamp() <= $this->maxAge ? self::FRESH : self::STALE;
    }
}
