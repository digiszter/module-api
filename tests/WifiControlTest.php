<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use SchoolOs\ModuleApi\Integration\Compatibility;
use SchoolOs\ModuleApi\Integration\IntegrationAdapter;
use SchoolOs\ModuleApi\Integration\IntegrationFunction;
use SchoolOs\ModuleApi\InvalidInput;
use SchoolOs\ModuleApi\Tests\Fixture\SampleWifiControl;
use SchoolOs\ModuleApi\Wifi\WeekWindows;
use SchoolOs\ModuleApi\Wifi\WifiControl;
use SchoolOs\ModuleApi\Wifi\WifiDesiredNetwork;
use SchoolOs\ModuleApi\Wifi\WifiDesiredState;
use SchoolOs\ModuleApi\Wifi\WifiNetwork;
use SchoolOs\ModuleApi\Wifi\WifiOverride;
use SchoolOs\ModuleApi\Wifi\WifiReport;

/** The port of `core.wifi` and its value objects, without a host: what an adapter package builds. */
final class WifiControlTest extends TestCase
{
    public function testAnAdapterOfTheCoreFunction(): void
    {
        $function = new IntegrationFunction(WifiControl::FUNCTION, WifiControl::VERSION, WifiControl::class,
            [WifiControl::SCHEDULE, WifiControl::ON_AIR, WifiControl::PASSWORDS]);
        $adapter = new IntegrationAdapter('sample_vendor.wifi', WifiControl::FUNCTION, '1.0', SampleWifiControl::class, [WifiControl::ON_AIR]);
        $this->assertSame([], Compatibility::problems($function, $adapter), 'every capability is optional');
        $this->assertSame(['schedule'], Compatibility::missing($adapter, [WifiControl::SCHEDULE]));
    }

    public function testAReportGivesTheMessageData(): void
    {
        $at = new DateTimeImmutable('2026-11-30T08:00:00+01:00');
        $report = new WifiReport('r-1', $at, false, [
            new WifiNetwork('net/0001', 'Room 101', WifiNetwork::ROOM, '101', true, [[600, 700], [480, 600], [1500, 1600]], null, 7),
            new WifiNetwork('net/0002', 'Room 102', WifiNetwork::ROOM, '102', override: new WifiOverride(WifiOverride::TEMPORARY, new DateTimeImmutable('2026-11-30T10:00:00+01:00'))),
            new WifiNetwork('net/0003', 'Guests', WifiNetwork::GUEST, onAir: false),
        ]);
        $this->assertSame(['complete' => false, 'networks' => [
            ['id' => 'net/0001', 'name' => 'Room 101', 'role' => 'room', 'room' => '101', 'enabled' => true, 'windows' => [[480, 700], [1500, 1600]], 'applied_generation' => 7],
            ['id' => 'net/0002', 'name' => 'Room 102', 'role' => 'room', 'room' => '102', 'override' => ['kind' => 'temporary', 'until' => '2026-11-30T10:00:00+01:00']],
            ['id' => 'net/0003', 'name' => 'Guests', 'role' => 'guest', 'on_air' => false],
        ]], $report->data(), 'the windows merged and sorted; a value not reported is left out, never false');
        $this->assertTrue((new WifiOverride(WifiOverride::DURABLE))->holds($at));
        $this->assertFalse((new WifiOverride(WifiOverride::TEMPORARY, $at))->holds($at), 'a temporary override ends at its until');
    }

    public function testADesiredStateGivesItsDocument(): void
    {
        $at = new DateTimeImmutable('2026-11-30T08:00:00+01:00');
        $state = new WifiDesiredState(1_800_000_000_000, $at, new DateTimeImmutable('2026-11-30T09:45:00+01:00'), 'Europe/Budapest', [
            new WifiDesiredNetwork('net/0001', true, [[465, 585]], new DateTimeImmutable('2026-11-30T09:45:00+01:00')),
            new WifiDesiredNetwork('net/0004', false, []),
        ]);
        $this->assertSame(['generation' => 1_800_000_000_000, 'computed_at' => '2026-11-30T08:00:00+01:00', 'valid_until' => '2026-11-30T09:45:00+01:00',
            'timezone' => 'Europe/Budapest', 'networks' => [
                ['id' => 'net/0001', 'on' => true, 'windows' => [[465, 585]], 'until' => '2026-11-30T09:45:00+01:00'],
                ['id' => 'net/0004', 'on' => false, 'windows' => []],
            ]], $state->data());
        $this->assertTrue($state->valid($at));
        $this->assertFalse($state->valid(new DateTimeImmutable('2026-11-30T09:45:00+01:00')), 'not applied after its valid_until');
        $this->assertSame([[0, WeekWindows::WEEK]], WeekWindows::normalise([[0, 5000], [5000, WeekWindows::WEEK]]), 'touching windows merge');
    }

    public function testInvalidValuesAreRefused(): void
    {
        $at = new DateTimeImmutable('2026-11-30T08:00:00+01:00');
        $network = new WifiNetwork('n1', 'Room 101', WifiNetwork::ROOM, '101');
        foreach ([
            'an id with a space' => static fn (): object => new WifiNetwork('n 1', 'x', WifiNetwork::OTHER),
            'a long id' => static fn (): object => new WifiNetwork(str_repeat('n', 65), 'x', WifiNetwork::OTHER),
            'an empty name' => static fn (): object => new WifiNetwork('n1', '', WifiNetwork::OTHER),
            'a name over 32 bytes' => static fn (): object => new WifiNetwork('n1', str_repeat('é', 17), WifiNetwork::OTHER),
            'a name with a newline' => static fn (): object => new WifiNetwork('n1', "a\nb", WifiNetwork::OTHER),
            'an unknown role' => static fn (): object => new WifiNetwork('n1', 'x', 'admin'),
            'a room network without its room' => static fn (): object => new WifiNetwork('n1', 'x', WifiNetwork::ROOM),
            'a room on a guest network' => static fn (): object => new WifiNetwork('n1', 'x', WifiNetwork::GUEST, '101'),
            'a long room number' => static fn (): object => new WifiNetwork('n1', 'x', WifiNetwork::ROOM, str_repeat('1', 21)),
            'a zero generation' => static fn (): object => new WifiNetwork('n1', 'x', WifiNetwork::OTHER, appliedGeneration: 0),
            'a window past the week' => static fn (): object => (object) WeekWindows::normalise([[0, WeekWindows::WEEK + 1]]),
            'an empty window' => static fn (): object => (object) WeekWindows::normalise([[10, 10]]),
            'a window of strings' => static fn (): object => (object) WeekWindows::normalise([['0', '10']]),
            'a durable override with an end' => static fn (): object => new WifiOverride(WifiOverride::DURABLE, $at),
            'a temporary override without an end' => static fn (): object => new WifiOverride(WifiOverride::TEMPORARY),
            'a report id with a space' => static fn (): object => new WifiReport('r 1', $at, true, []),
            'a network twice' => static fn (): object => new WifiReport('r', $at, true, [$network, $network]),
            'not a network' => static fn (): object => new WifiReport('r', $at, true, [['id' => 'n1']]),
            'too many networks' => static fn (): object => new WifiReport('r', $at, true, array_map(
                static fn (int $i): WifiNetwork => new WifiNetwork("n$i", 'x', WifiNetwork::OTHER), range(1, WifiReport::MAX_NETWORKS + 1))),
            'a zero generation desired' => static fn (): object => new WifiDesiredState(0, $at, $at->modify('+1 hour'), 'UTC', []),
            'a validity before its computation' => static fn (): object => new WifiDesiredState(1, $at, $at, 'UTC', []),
            'a desired network twice' => static fn (): object => new WifiDesiredState(1, $at, $at->modify('+1 hour'), 'UTC',
                [new WifiDesiredNetwork('n1', false, []), new WifiDesiredNetwork('n1', false, [])]),
        ] as $case => $build) {
            try {
                $build();
                $this->fail("accepted: $case");
            } catch (InvalidInput) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
