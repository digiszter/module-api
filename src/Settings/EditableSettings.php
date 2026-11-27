<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

/**
 * The module's editable settings (port): the stored value of every registered {@see Field}, or its default
 * ({@see \SchoolOs\ModuleApi\Registrar::settingsPage()}, {@see \SchoolOs\ModuleApi\Registrar::editableSettings()}).
 * Saving a key the module did not register is a programming error ({@see \OutOfBoundsException}); reading one gives its
 * stored value of the module's own state, or ''. It writes on the module's database connection, so a save inside a
 * transaction is part of it.
 *
 * Next to the fields, the module may keep a few values of its own state in the same store ({@see stored()}, {@see set()},
 * {@see claim()}, {@see remove()}: any key, e.g. when a letter went out); they are not on a settings page.
 */
interface EditableSettings
{
    public function get(string $key): string;

    public function isOn(string $key): bool;

    public function integer(string $key): int;

    /**
     * Saves the given keys (a switch: '1' or ''/null for off), checked by their field's rules; the others stay.
     *
     * @param array<string,string|null> $values
     * @return list<string> the keys whose value changed
     * @throws \SchoolOs\ModuleApi\InvalidInput a value breaks its field's rule (nothing is saved)
     */
    public function save(array $values, ?int $accountId = null): array;

    /** The stored value of a key (a field's or the module's own state), or null when nothing is stored. */
    public function stored(string $key): ?string;

    /** Stores a value as it is (no field rule; a field's value or the module's own state). */
    public function set(string $key, string $value, ?int $accountId = null): void;

    /** Stores the value only if nothing is stored under the key yet (at once for concurrent requests): true if it did. */
    public function claim(string $key, string $value, ?int $accountId = null): bool;

    /** Removes the stored value (a field falls back to its default). */
    public function remove(string $key): void;
}
