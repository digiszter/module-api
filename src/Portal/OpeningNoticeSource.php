<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/** The module's news letter when something opens ({@see \SchoolOs\ModuleApi\Registrar::openingNotice()}). */
interface OpeningNoticeSource
{
    public function notice(): OpeningNotice;
}
