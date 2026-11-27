<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

/**
 * Who could log in to a kiosk whose users are counted, never named ({@see Kiosk::$anonymous}, e.g. this season's exam
 * candidates): their ids only (the subjects of its login). The statistics show how many of them used it.
 */
interface KioskUserIds
{
    /** @return list<string> */
    public function ids(): array;
}
