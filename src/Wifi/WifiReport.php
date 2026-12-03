<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Wifi;

use DateTimeImmutable;
use SchoolOs\ModuleApi\Integration\ExternalId;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * What a source sees at one moment: its networks and their state.
 *
 * - `$id`: the report's stable id at the source (sent again, it keeps it; 1-128 printable ASCII characters);
 * - `$observedAt`: when it looked; per network the newer observation wins, a late older report changes nothing;
 * - `$complete`: it lists every network of the source (one left out is gone); a partial report (an acknowledgement of a
 *   few networks) changes only the listed ones.
 */
final readonly class WifiReport
{
    /** A report holds at most this many networks. */
    public const MAX_NETWORKS = 500;

    /** @var list<WifiNetwork> */
    public array $networks;

    /** @param array<mixed> $networks a list of {@see WifiNetwork} */
    public function __construct(public string $id, public DateTimeImmutable $observedAt, public bool $complete, array $networks)
    {
        if (preg_match(ExternalId::VALUE, $id) !== 1) {
            throw new InvalidInput('A jelentés azonosítója 1–128 nyomtatható ASCII-karakter, szóköz nélkül.');
        }
        if (count($networks) > self::MAX_NETWORKS) {
            throw new InvalidInput('Egy jelentésben legfeljebb '.self::MAX_NETWORKS.' hálózat lehet.');
        }
        $list = [];
        foreach ($networks as $network) {
            if (!$network instanceof WifiNetwork) {
                throw new InvalidInput('Egy jelentés hálózatai WifiNetwork-ök.');
            }
            if (isset($list[$network->id])) {
                throw new InvalidInput('Egy hálózat kétszer szerepel a jelentésben.');
            }
            $list[$network->id] = $network;
        }
        $this->networks = array_values($list);
    }

    /** @return array<string,mixed> the message's `data` (the integration contract's `wifi-control/report-1.0.json`) */
    public function data(): array
    {
        return ['complete' => $this->complete, 'networks' => array_map(static fn (WifiNetwork $n): array => $n->data(), $this->networks)];
    }
}
