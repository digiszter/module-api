<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests\Fixture;

/** A function's port: the records of an outside feed. */
interface SampleFeed
{
    /** @return list<array{id:string,text:string}> */
    public function records(): array;
}
