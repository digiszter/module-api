<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

/**
 * A day's programme on the school's displays ({@see LiveSlideSource}): its title, the day (`Y-m-d`), whether the sign-up
 * is open (and the call to sign up), and its time slots.
 */
final readonly class Programme
{
    /** @param list<ProgrammeSlot> $slots */
    public function __construct(public string $title, public string $date, public bool $signUpOpen, public string $signUpCall, public array $slots)
    {
    }
}
