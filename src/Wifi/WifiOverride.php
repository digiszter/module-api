<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Wifi;

use DateTimeImmutable;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * A local override of a network, set where the network is managed (the school's own decision, D-10): temporary until a
 * time, or durable until it is lifted there. It takes precedence: the host leaves the network out of the desired state
 * while it holds, and takes it back into the plan when it ends (a temporary one at `until`, a durable one when a report
 * no longer carries it). It is kept apart from the network's observed state: an override is never a fault or a drift.
 */
final readonly class WifiOverride
{
    public const TEMPORARY = 'temporary';
    public const DURABLE = 'durable';

    /** @param ?DateTimeImmutable $until the end of a temporary override (required), null for a durable one */
    public function __construct(public string $kind, public ?DateTimeImmutable $until = null)
    {
        if (!in_array($kind, [self::TEMPORARY, self::DURABLE], true)) {
            throw new InvalidInput('A helyi felülbírálás temporary vagy durable.');
        }
        if (($kind === self::TEMPORARY) !== ($until !== null)) {
            throw new InvalidInput('Az ideiglenes felülbírálásnak van vége (until), a tartósnak nincs.');
        }
    }

    /** Whether it holds at the time. */
    public function holds(DateTimeImmutable $at): bool
    {
        return $this->until === null || $this->until > $at;
    }

    /** @return array<string,string> the report's `override` */
    public function data(): array
    {
        return ['kind' => $this->kind] + ($this->until === null ? [] : ['until' => $this->until->format(DATE_RFC3339)]);
    }
}
