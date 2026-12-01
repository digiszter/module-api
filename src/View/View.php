<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\View;

use SchoolOs\ModuleApi\Directory\StaffMember;

/**
 * What a module's template gets as `$view`: escaping, the module's static files and the application's common elements.
 * Every value written into HTML goes through {@see e()}; the other methods return ready HTML.
 */
interface View
{
    /** A text escaped for HTML content and attribute values. */
    public function e(string $text): string;

    /** The URL of one of the module's static files (`notes.css` → `/assets/modules/<name>/notes.css?v=…`). */
    public function asset(string $file): string;

    /** The hidden CSRF field a form of the page posts (empty where the frame protects the form otherwise). */
    public function csrfField(): string;

    /** One of the application's icons (HTML), by its name in the icon set (`trash3`, `check2-circle`). */
    public function icon(string $name, string $class = ''): string;

    /** A free text a user wrote, as HTML: escaped, its links and addresses clickable, its line breaks kept. */
    public function text(string $text): string;

    /** A one-line free text as HTML: like {@see text()}, without line breaks. */
    public function line(string $text): string;

    /**
     * A text template of the module's settings ({@see \SchoolOs\ModuleApi\Settings\Field::template()}: minimal Markdown
     * with `{placeholders}`) as HTML, the values filled in escaped, as the letters render it.
     *
     * @param array<string,string> $values
     */
    public function template(string $template, array $values = []): string;

    /** The page's title in the title bar (HTML, in a template of {@see \SchoolOs\ModuleApi\Http\Page::renderBody()}). */
    public function heading(string $title): string;

    /**
     * The application's searchable user picker (HTML): checkboxes named `<name>[]`, the selected ones first.
     *
     * @param list<StaffMember> $users
     * @param list<int> $selected
     */
    public function userPicker(string $name, array $users, array $selected): string;

    /**
     * The host's room picker ({@see \SchoolOs\ModuleApi\Rooms\Rooms}): a list of the registry's rooms by floor and, with
     * `$allowNew`, „Új terem…” with a field for a new room's name. With an empty `$label` it is the bare picker, without
     * its label row: the caller's row gives the label.
     * {@see \SchoolOs\ModuleApi\Rooms\Rooms::picked()} reads the choice.
     */
    public function roomPicker(string $name, string $id, string $value, bool $disabled = false, string $label = 'Terem', bool $allowNew = true): string;

    /** The host's place picker of an item ({@see LocationPicker}, HTML): the school's bookable rooms, a room request, elsewhere. */
    public function locationPicker(LocationPicker $picker): string;

    /**
     * The attributes of a page's own `<html>` element that give it the host's colour theme for kiosks (a kiosk's page,
     * which draws its whole frame): `<html lang="hu" <?= $view->themeAttributes() ?>>`. The page follows the light or
     * dark setting of the device, between the host's light and dark kiosk theme ({@see themeHead()}).
     */
    public function themeAttributes(): string;

    /**
     * The theme's part of such a page's `<head>` (HTML), before the module's own stylesheet: the colour scheme, the switch
     * to the dark theme on a dark device before the first paint, and the host's theme stylesheets. The module's
     * stylesheet uses their colour roles (`--bg`, `--surface`, `--surface-alt`, `--text`, `--text-muted`, `--border`,
     * `--focus`, `--label`, `--danger`, `--success`, `--primary-fill` with `--primary-text`…) instead of fixed colours.
     */
    public function themeHead(): string;
}
