<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi;

/**
 * A module's manifest: its name (the key of its block in the `modules` section of the settings, its log channel, its
 * static files' directory `/assets/modules/<name>/`) and the database tables it owns. A module reads and writes only
 * its own tables; no other module or core class reads them. The tables are listed by name, so a module keeps its
 * existing tables whatever their prefix.
 *
 * Its code is the short key the host stores the module's data under: its settings, its notifications' code and live mail
 * switch, its direct mails' kinds, its room bookings' source. It is the name by default; a module that existed before
 * its conversion keeps its old code, so its stored data stays its own.
 */
final readonly class Manifest
{
    /** @var list<string> */
    public array $tables;

    public string $code;

    /**
     * @param list<string> $tables
     */
    public function __construct(public string $name, array $tables = [], ?string $code = null)
    {
        $this->code = $code ?? $name;
        if (preg_match('/^[a-z][a-z0-9_]{1,39}$/', $this->code) !== 1) {
            throw new InvalidRegistration("A module code is 2-40 lower-case letters, digits and _, starting with a letter: {$this->code}");
        }
        if (preg_match('/^[a-z][a-z0-9_]{1,39}$/', $name) !== 1) {
            throw new InvalidRegistration("A module name is 2-40 lower-case letters, digits and _, starting with a letter: $name");
        }
        foreach ($tables as $table) {
            if (preg_match('/^[a-z][a-z0-9_]{0,63}$/', $table) !== 1) {
                throw new InvalidRegistration("A table name is lower-case letters, digits and _: $table");
            }
        }
        if (count(array_unique($tables)) !== count($tables)) {
            throw new InvalidRegistration('A table is listed twice in the manifest of '.$name);
        }
        $this->tables = $tables;
    }
}
