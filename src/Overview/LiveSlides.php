<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

/**
 * The live slides of the switched-on modules (port), for the module that shows them on the school's displays: every
 * {@see LiveSlideSource} registered with {@see \SchoolOs\ModuleApi\Registrar::liveSlide()}, by its key.
 */
interface LiveSlides
{
    /**
     * The sources by their keys (a show stores the key, so it never changes).
     *
     * @return array<string,LiveSlideSource>
     */
    public function sources(): array;
}
