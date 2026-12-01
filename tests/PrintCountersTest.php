<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use SchoolOs\ModuleApi\Integration\Compatibility;
use SchoolOs\ModuleApi\Integration\IntegrationAdapter;
use SchoolOs\ModuleApi\Integration\IntegrationFunction;
use SchoolOs\ModuleApi\InvalidInput;
use SchoolOs\ModuleApi\Printing\PrintCounterReading;
use SchoolOs\ModuleApi\Printing\PrintCounterSnapshot;
use SchoolOs\ModuleApi\Printing\PrintersSource;
use SchoolOs\ModuleApi\Tests\Fixture\SamplePrintersSource;

/** The port of `core.printers` and its value objects, without a host: what an adapter package builds. */
final class PrintCountersTest extends TestCase
{
    public function testAnAdapterOfTheCoreFunction(): void
    {
        $function = new IntegrationFunction(PrintersSource::FUNCTION, PrintersSource::VERSION, PrintersSource::class, [PrintersSource::COPY, PrintersSource::SCAN]);
        $adapter = new IntegrationAdapter('sample_vendor.printers', PrintersSource::FUNCTION, '1.0', SamplePrintersSource::class, [PrintersSource::SCAN]);
        $this->assertSame([], Compatibility::problems($function, $adapter));
        $this->assertSame(['copy'], Compatibility::missing($adapter, [PrintersSource::COPY]));
    }

    public function testASnapshotGivesTheMessageData(): void
    {
        $at = new DateTimeImmutable('2026-11-30T21:15:00+01:00');
        $snapshot = new PrintCounterSnapshot('m-1', 'sample-1', 'Sample 360', $at, false, [
            new PrintCounterReading('sample.anna', 'sample.anna@example.org', 10, 2, 3, null, 4),
            new PrintCounterReading('0207', '', 5, 0),
        ]);
        $this->assertNull($snapshot->day, 'no day: the host takes the school day of the reading');
        $this->assertSame(['device' => 'sample-1', 'model' => 'Sample 360', 'snapshot' => 'partial', 'unit' => 'pages', 'users' => [
            ['id' => 'sample.anna', 'email' => 'sample.anna@example.org', 'print' => ['bw' => 10, 'color' => 2], 'copy' => ['bw' => 3], 'scan' => ['total' => 4]],
            ['id' => '0207', 'print' => ['bw' => 5, 'color' => 0]],
        ]], $snapshot->data(), 'a value not reported is left out, never 0');
        $older = new PrintCounterSnapshot('m-0', 'sample-1', '', $at, true, [], new DateTimeImmutable('2026-11-28'));
        $this->assertSame(['device' => 'sample-1', 'snapshot' => 'full', 'unit' => 'pages', 'day' => '2026-11-28', 'users' => []], $older->data());
    }

    public function testInvalidValuesAreRefused(): void
    {
        $at = new DateTimeImmutable('2026-11-30T21:15:00+01:00');
        $reading = new PrintCounterReading('sample.anna', '', 1, 0);
        foreach ([
            'a device with a space' => static fn (): object => new PrintCounterSnapshot('m', 'sample 1', '', $at, true, []),
            'a long model' => static fn (): object => new PrintCounterSnapshot('m', 'sample-1', str_repeat('m', 61), $at, true, []),
            'a model with a newline' => static fn (): object => new PrintCounterSnapshot('m', 'sample-1', "a\nb", $at, true, []),
            'too many accounts' => static fn (): object => new PrintCounterSnapshot('m', 'sample-1', '', $at, true,
                array_map(static fn (int $i): PrintCounterReading => new PrintCounterReading("u$i", '', 0, 0), range(1, PrintCounterSnapshot::MAX_USERS + 1))),
            'an account twice' => static fn (): object => new PrintCounterSnapshot('m', 'sample-1', '', $at, true, [$reading, $reading]),
            'not a reading' => static fn (): object => new PrintCounterSnapshot('m', 'sample-1', '', $at, true, [['id' => 'x']]),
            'an empty account' => static fn (): object => new PrintCounterReading('', '', 0, 0),
            'spaces around the account' => static fn (): object => new PrintCounterReading(' x', '', 0, 0),
            'a long e-mail' => static fn (): object => new PrintCounterReading('x', str_repeat('a', 101), 0, 0),
            'a negative counter' => static fn (): object => new PrintCounterReading('x', '', -1, 0),
            'over the column' => static fn (): object => new PrintCounterReading('x', '', 0, 0, null, null, PrintCounterReading::MAX + 1),
        ] as $case => $build) {
            try {
                $build();
                $this->fail($case);
            } catch (InvalidInput) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
