<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests\Fixture;

use DateTimeImmutable;
use SchoolOs\ModuleApi\Wifi\WifiControl;
use SchoolOs\ModuleApi\Wifi\WifiDesiredState;
use SchoolOs\ModuleApi\Wifi\WifiReport;

/** A vendor's in-process adapter of `core.wifi` (the tests' sample): no networks, nothing to apply. */
final class SampleWifiControl implements WifiControl
{
    public function report(): WifiReport
    {
        return new WifiReport('sample-0', new DateTimeImmutable('2026-11-30T08:00:00+01:00'), true, []);
    }

    public function apply(WifiDesiredState $desired): WifiReport
    {
        return $this->report();
    }

    public function password(string $network): ?string
    {
        return null;
    }
}
