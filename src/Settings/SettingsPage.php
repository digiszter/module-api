<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A settings screen of the module, built by the host: the form of its groups with the application's save bar, at the
 * screen's path (`/<screen>`, read right `<screen>_o`), saved by a POST to `$savePath` (write right `<screen>_i`). The
 * screen is one of the module's main module screens, or one placed in a main module of the host
 * ({@see \SchoolOs\ModuleApi\Menu\PlacedScreen}). Its `$hooks` (a {@see SettingsPageHooks} of the module) lock fields
 * and act after a save.
 */
final readonly class SettingsPage
{
    /** @var list<FieldGroup> */
    public array $groups;

    /**
     * @param list<FieldGroup> $groups
     * @param class-string<SettingsPageHooks>|null $hooks
     */
    public function __construct(public string $screen, public string $title, public string $savePath, array $groups, public string $intro = '',
        public ?string $hooks = null)
    {
        if (preg_match('/^[a-z][a-z0-9_]{1,61}$/', $screen) !== 1) {
            throw new InvalidRegistration("A settings page's screen is a screen key: $screen");
        }
        if (preg_match('#^/[A-Za-z0-9_\-/]+$#', $savePath) !== 1) {
            throw new InvalidRegistration("The settings page $screen saves to a path (/…): $savePath");
        }
        if ($groups === []) {
            throw new InvalidRegistration("The settings page $screen has no group");
        }
        $this->groups = $groups;
    }
}
