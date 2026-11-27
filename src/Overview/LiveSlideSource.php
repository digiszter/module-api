<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

use DateTimeImmutable;

/**
 * A live slide of the module on the school's displays ({@see \SchoolOs\ModuleApi\Registrar::liveSlide()}): the display's
 * staff put it into a show by its label; it shows while the module has a programme to show.
 */
interface LiveSlideSource
{
    /** The slide's name in the show's editor. */
    public function label(): string;

    /** One sentence in the editor on when the slide has something to show. */
    public function note(): string;

    /** The programme to show now, or null: the slide is skipped. */
    public function programme(DateTimeImmutable $now): ?Programme;
}
