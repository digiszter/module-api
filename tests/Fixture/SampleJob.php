<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests\Fixture;

use SchoolOs\ModuleApi\Job\JobHandler;

final class SampleJob implements JobHandler
{
    public function run(\DateTimeImmutable $now): ?string
    {
        return null;
    }
}
