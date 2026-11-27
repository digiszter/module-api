<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

use PHPUnit\Framework\TestCase;

/**
 * The recorded surface (`api.txt`) is the real one: a change to the API changes the file in the same commit, with a
 * CHANGELOG.md entry under the version it goes into (`php bin/snapshot.php > api.txt`).
 */
final class ApiSnapshotTest extends TestCase
{
    public function testTheRecordedSurfaceIsTheRealOne(): void
    {
        $this->assertSame((string) file_get_contents(__DIR__.'/../api.txt'), ApiSnapshot::generate(realpath(__DIR__.'/../src') ?: ''),
            'the API changed: regenerate api.txt (php bin/snapshot.php > api.txt) and add a CHANGELOG.md entry');
    }

    public function testTheChangelogNamesAVersion(): void
    {
        $this->assertMatchesRegularExpression('/^## \d+\.\d+\.\d+ /m', (string) file_get_contents(__DIR__.'/../CHANGELOG.md'));
    }
}
