<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Data;

/**
 * The module's own step of the school year's rollover ({@see \SchoolOs\ModuleApi\Registrar::yearEndStep()}): the host
 * backs up its tables, shows its line in the rollover's preview, and runs it in the rollover's transaction (the module
 * switched off too).
 */
interface YearEndStep
{
    /**
     * The manifest tables the step writes: the rollover backs them up first.
     *
     * @return list<string>
     */
    public function tables(): array;

    /** The step's line in the rollover's preview (plain text); '' when it has nothing to say. It writes nothing. */
    public function preview(): string;

    /** The step: the school year `$fromYear` (`2025/2026`) ends, `$toYear` starts. */
    public function apply(string $fromYear, string $toYear): void;
}
