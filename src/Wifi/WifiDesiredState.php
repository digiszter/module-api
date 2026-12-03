<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Wifi;

use DateTimeImmutable;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * The current desired state of one source's networks: one document, not a queue of commands. It lists only the room
 * networks the host plans (none under a local override); a network it does not list is left as it is.
 *
 * - `$generation`: grows whenever the content changes (never with the time alone); an adapter acknowledges a network
 *   with it ({@see WifiNetwork::$appliedGeneration});
 * - `$validUntil`: after it the document is not applied (the adapter asks for the current one); it ends at the next
 *   local midnight (the plan's day rolls) or at the next change of a network's `on`, whichever comes first;
 * - `$timezone`: the zone of the windows' minutes (the school's).
 */
final readonly class WifiDesiredState
{
    /** @var list<WifiDesiredNetwork> */
    public array $networks;

    /** @param array<mixed> $networks a list of {@see WifiDesiredNetwork} */
    public function __construct(
        public int $generation,
        public DateTimeImmutable $computedAt,
        public DateTimeImmutable $validUntil,
        public string $timezone,
        array $networks,
    ) {
        if ($generation < 1) {
            throw new InvalidInput('A generáció pozitív egész.');
        }
        if ($validUntil <= $computedAt) {
            throw new InvalidInput('Az érvényesség vége a számítás utáni időpont.');
        }
        $list = [];
        foreach ($networks as $network) {
            if (!$network instanceof WifiDesiredNetwork || isset($list[$network->id])) {
                throw new InvalidInput('A kívánt állapot hálózatai egyszer szereplő WifiDesiredNetwork-ök.');
            }
            $list[$network->id] = $network;
        }
        $this->networks = array_values($list);
    }

    /** Whether it may be applied at the time. */
    public function valid(DateTimeImmutable $at): bool
    {
        return $at < $this->validUntil;
    }

    /** @return array<string,mixed> the HTTPS form's document (the integration contract's `wifi-control/desired-1.0.json`, without its `version`) */
    public function data(): array
    {
        return ['generation' => $this->generation, 'computed_at' => $this->computedAt->format(DATE_RFC3339),
            'valid_until' => $this->validUntil->format(DATE_RFC3339), 'timezone' => $this->timezone,
            'networks' => array_map(static fn (WifiDesiredNetwork $n): array => $n->data(), $this->networks)];
    }
}
