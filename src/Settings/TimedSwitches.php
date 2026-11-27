<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

use DateTimeImmutable;

/**
 * The module's timed switches ({@see TimedSwitch}), by the switch's key (a port of the host). The switch is the current
 * state; a time already come counts from its minute, also before the host's job has switched it.
 */
interface TimedSwitches
{
    /** Whether the switch is on at `$at` (now: null). */
    public function isOn(string $switch, ?DateTimeImmutable $at = null): bool;

    /** The automatic opening's moment, or null when none is set. */
    public function opensAt(string $switch): ?DateTimeImmutable;

    /** The automatic closing's moment, or null when none is set. */
    public function closesAt(string $switch): ?DateTimeImmutable;

    /**
     * Carries out the times that have come (the host's job calls it for every timed switch; a module calls it where it
     * needs the switch's final state at once): the switch takes its final state, the times are cleared.
     *
     * @return ?string one sentence on what happened, or null: nothing
     */
    public function apply(string $switch, DateTimeImmutable $now): ?string;

    /**
     * After a save of the module's settings (the changed keys): a time already past happens at once, and a switch turned
     * by hand while a time is still pending warns that this overrides the schedule.
     *
     * @param list<string> $changed
     * @return ?string the sentence for the save's message, or null
     */
    public function noticeAfterSave(string $switch, DateTimeImmutable $now, array $changed): ?string;

    /**
     * The warning when the save turned the switch by hand (`$changed` names it) while a time of it is still pending: the
     * time will switch it again. Null when there is nothing to warn about. {@see noticeAfterSave()} includes it.
     *
     * @param list<string> $changed
     */
    public function overrideWarning(string $switch, DateTimeImmutable $now, array $changed): ?string;
}
