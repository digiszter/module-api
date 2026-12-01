<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests\Fixture;

use SchoolOs\ModuleApi\Printing\PrintersSource;

/** A vendor's in-process adapter of `core.printers` (the tests' sample). */
final class SamplePrintersSource implements PrintersSource
{
    public function snapshots(): array
    {
        return [];
    }
}
