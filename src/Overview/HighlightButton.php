<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

/** A button of an overview card ({@see Highlight}): its label, the path it opens and its Bootstrap Icons name (without `bi-`). */
final readonly class HighlightButton
{
    public function __construct(public string $label, public string $url, public string $icon)
    {
    }
}
