<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * A line of a student's day on the portal's „Ma és holnap” card ({@see DayItemSource}): the time (`HH:MM`, '' for a
 * notice without a time) and its end, the text, a detail under it (the presenter, the room), the kind (the module's
 * code for a line of its own, `notice` for a call to act), and a link after it (a path of the portal or an outside
 * address, with its label). An icon is one of the module's static SVG files.
 */
final readonly class DayItem
{
    public const NOTICE = 'notice';

    public function __construct(
        public string $time,
        public string $text,
        public string $kind,
        public string $end = '',
        public string $meta = '',
        public string $url = '',
        public string $link = '',
        public string $icon = '',
    ) {
    }
}
