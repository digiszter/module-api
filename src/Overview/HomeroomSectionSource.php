<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Overview;

/**
 * A section of the module on the homeroom teacher's class page ({@see \SchoolOs\ModuleApi\Registrar::homeroomSection()}),
 * after the day's card. The section is the module's own markup, rendered from its template
 * ({@see \SchoolOs\ModuleApi\View\Templates}); its styles are the module's static files.
 */
interface HomeroomSectionSource
{
    /**
     * The stylesheets the section needs (files of the module's static directory, `css/my_class.css`).
     *
     * @return list<string>
     */
    public function styles(): array;

    /** The section of the class (its code, `10a`), or null: nothing to show. */
    public function section(string $classCode): ?string;
}
