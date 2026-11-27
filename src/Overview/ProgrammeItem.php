<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

/** One item of a programme's time slot ({@see Programme}): the place, the title, a detail (the presenter) and a short tag. */
final readonly class ProgrammeItem
{
    public function __construct(public string $place, public string $title, public string $detail = '', public string $tag = '')
    {
    }
}
