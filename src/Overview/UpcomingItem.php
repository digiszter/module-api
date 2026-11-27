<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

/**
 * A line of the upcoming list ({@see UpcomingSource}): its first day (`Y-m-d`) and last one ('' for a single day), a short
 * label, the details (plain text; `**…**` is bold), the page that shows more ('' without one) and a Bootstrap icon's name.
 */
final readonly class UpcomingItem
{
    public function __construct(
        public string $date,
        public string $until,
        public string $label,
        public string $text = '',
        public string $url = '',
        public string $icon = 'calendar3',
    ) {
    }
}
