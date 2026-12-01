<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests\Fixture;

final class SampleFeedAdapter implements SampleFeed
{
    public function records(): array
    {
        return [['id' => 'r-1', 'text' => 'Minta']];
    }
}
