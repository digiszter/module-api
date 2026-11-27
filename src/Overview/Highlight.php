<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

/**
 * A card at the top of a staff member's overview about an upcoming event of theirs ({@see HighlightSource}): the title,
 * when (`november 6., csütörtök — 12 nap múlva`), the lines about them (plain text), the buttons to the pages they act on
 * (only those they can open), the details under a line (by the line's index; with a summary they are folded) and the
 * lines that are a person's own words (their web addresses become links).
 */
final readonly class Highlight
{
    /**
     * @param list<string> $lines
     * @param list<HighlightButton> $buttons
     * @param array<int,array{lines:list<string>,summary:string}> $details
     * @param list<int> $freeTextLines
     */
    public function __construct(
        public string $title,
        public string $when,
        public array $lines = [],
        public array $buttons = [],
        public array $details = [],
        public array $freeTextLines = [],
    ) {
    }
}
