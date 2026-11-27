<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Menu;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A screen of a main module's menu: its title, its key (also its path, `/<key>`, and the stem of its rights: `<key>_o`
 * to read, `<key>_i` to write) and its icon: a Bootstrap Icons name of the host (`bi-journal-text`) or one of the
 * module's own ({@see self::ICON}: `<module>-<file>`, from the module's static files' `icons/<file>.svg`). A screen with a {@see $role} (a
 * {@see \SchoolOs\ModuleApi\Auth\Role} of the module) has no rights: it is in the menu of whom the role's rule holds for.
 */
final readonly class Screen
{
    /**
     * An icon's name: `bi-<name>` (the host's Bootstrap Icons), or `<module>-<file>` (the module's own: its name, a hyphen
     * and the name of an SVG file of its static files' `icons/` directory; the host builds them into the module's sprite
     * when it publishes its static files).
     */
    public const ICON = '/^[a-z][a-z0-9_]{1,39}-[a-z0-9]+(-[a-z0-9]+)*$/';

    public function __construct(public string $title, public string $key, public string $icon, public ?string $role = null)
    {
        if (trim($title) === '') {
            throw new InvalidRegistration("The screen $key has no title");
        }
        if (preg_match('/^[a-z][a-z0-9_]{1,61}$/', $key) !== 1) {
            throw new InvalidRegistration("A screen key is lower-case letters, digits and _: $key");
        }
        if (preg_match(self::ICON, $icon) !== 1) {
            throw new InvalidRegistration("A screen icon is a Bootstrap Icons name (bi-…) or one of the module's own (<module>-…): $icon");
        }
        if ($role !== null && preg_match('/^[a-z][a-z0-9_]{1,63}$/', $role) !== 1) {
            throw new InvalidRegistration("The screen $key names no role key: $role");
        }
    }
}
