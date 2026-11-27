<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * A module's tile on the portal's start page: its title, one status line, an icon (the inner SVG markup of a 24×24
 * outline icon, drawn with the frame's stroke) and whether it needs the student's attention (highlighted, first). Under
 * the status: a progress (`[done, all]` with its label, „2 / 3 blokk kész”), a deadline („Jelentkezés: péntek 20:00-ig”)
 * and short lines, each `[a highlighted start, the text]` (`['10:00–10:45', 'Az előadás címe · 302']`; the start may be
 * empty). The tile leads to the module's page (`/<key>`).
 */
final readonly class Tile
{
    /**
     * @param ?array{0:int,1:int} $progress
     * @param list<array{0:string,1:string}> $lines
     */
    public function __construct(
        public string $title,
        public string $status,
        public string $icon = '',
        public bool $attention = false,
        public ?array $progress = null,
        public string $progressLabel = '',
        public string $deadline = '',
        public array $lines = [],
    ) {
    }
}
