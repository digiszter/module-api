<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

/**
 * A section of a day card ({@see DaySectionSource}): its title, its lines (plain text the host escapes; `**…**` is bold)
 * and the page that shows more ('' without one), or a page per line (by the line's index).
 */
final readonly class DaySection
{
    /**
     * @param list<string> $lines
     * @param array<int,string> $lineUrls
     */
    public function __construct(public string $title, public array $lines, public string $url = '', public array $lineUrls = [])
    {
    }
}
