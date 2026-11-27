<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\View;

/**
 * Renders one of the module's templates to markup outside a response (a section another page shows, a PDF's body): the
 * template gets `$view` ({@see View}) and the data's keys as its variables, like a page's.
 */
interface Templates
{
    /** @param array<string,mixed> $data */
    public function render(string $template, array $data = []): string;
}
