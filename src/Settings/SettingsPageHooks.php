<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

/**
 * What the module adds to the save of one of its settings pages ({@see SettingsPage::$hooks}): the fields that cannot
 * change now, and the work after a save that changed something (the timed switches' notices, a sync of what follows the
 * settings).
 */
interface SettingsPageHooks
{
    /**
     * The fields that cannot change now: key → why (shown under the field; the form disables them, the save keeps them).
     *
     * @return array<string,string>
     */
    public function locked(): array;

    /**
     * After a save that changed the keys `$changed` (the values before the save: `$before`, every field of the page).
     *
     * @param list<string> $changed
     * @param array<string,string> $before
     * @return ?string a warning for the save's message, or null
     */
    public function afterSave(array $changed, array $before, ?int $accountId): ?string;
}
