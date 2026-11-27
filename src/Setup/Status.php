<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Setup;

/** The state of a setup requirement: met or missing, with one sentence for the setup page. */
final readonly class Status
{
    private function __construct(public bool $met, public string $detail)
    {
    }

    public static function met(string $detail): self
    {
        return new self(true, $detail);
    }

    public static function missing(string $detail): self
    {
        return new self(false, $detail);
    }
}
