<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Rooms;

/** The module's visitors on the reception's list ({@see \SchoolOs\ModuleApi\Registrar::receptionVisitors()}). */
interface ReceptionVisitorSource
{
    /**
     * The visitors between the two days (`Y-m-d`, both included).
     *
     * @return list<ReceptionVisitor>
     */
    public function visitors(string $from, string $to): array;
}
