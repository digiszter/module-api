<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Menu;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A main module of the staff menu: its name (the menu label), its icon, its screens (the first is where the menu item
 * leads, unless `$home` names another of them) and its action rights (right key → label; the permission editor shows them
 * under the main module).
 */
final readonly class MainModule
{
    /** An icon's name, as a screen's ({@see Screen::ICON}). */
    public const ICON = Screen::ICON;

    /** @var list<Screen> */
    public array $screens;

    /**
     * @param list<Screen> $screens
     * @param array<string,string> $rights
     */
    public function __construct(public string $name, public string $icon, array $screens, public array $rights = [], public ?string $home = null)
    {
        if (trim($name) === '') {
            throw new InvalidRegistration('A main module has no name');
        }
        if (preg_match(self::ICON, $icon) !== 1) {
            throw new InvalidRegistration("A main module icon is a Bootstrap Icons name (bi-…) or one of the module's own (<module>-…): $icon");
        }
        if ($screens === []) {
            throw new InvalidRegistration("The main module $name has no screen");
        }
        foreach ($rights as $key => $label) {
            if (preg_match('/^[a-z][a-z0-9_]{1,63}$/', (string) $key) !== 1 || trim($label) === '') {
                throw new InvalidRegistration("An action right of $name is a key of lower-case letters, digits and _ with a label");
            }
        }
        if ($home !== null && !in_array($home, array_map(static fn (Screen $screen): string => $screen->key, $screens), true)) {
            throw new InvalidRegistration("The home screen of $name is none of its screens: $home");
        }
        $this->screens = $screens;
    }

    /** The screen the menu item leads to. */
    public function homeScreen(): string
    {
        return $this->home ?? $this->screens[0]->key;
    }
}
