<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Wifi;

use DateTimeImmutable;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * One network's desired state: its weekly on-windows (for a source with {@see WifiControl::SCHEDULE}), and for a source
 * without it whether it is on now and until when that holds (`$until`: the next change; null: no change within the
 * week). The two never contradict: `$on` is what the windows say now.
 */
final readonly class WifiDesiredNetwork
{
    /** @var list<array{0:int,1:int}> */
    public array $windows;

    /** @param array<mixed> $windows the weekly on-windows ({@see WeekWindows}) */
    public function __construct(public string $id, public bool $on, array $windows, public ?DateTimeImmutable $until = null)
    {
        if (preg_match(WifiNetwork::ID, $id) !== 1) {
            throw new InvalidInput('A hálózat azonosítója 1–64 nyomtatható ASCII-karakter.');
        }
        $this->windows = WeekWindows::normalise($windows);
    }

    /** @return array<string,mixed> the desired state's `networks` item */
    public function data(): array
    {
        return ['id' => $this->id, 'on' => $this->on, 'windows' => $this->windows] + ($this->until === null ? [] : ['until' => $this->until->format(DATE_RFC3339)]);
    }
}
