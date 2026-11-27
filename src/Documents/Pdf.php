<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Documents;

/**
 * Makes a PDF of an HTML document (a port of the host): the module renders the document from its template
 * ({@see \SchoolOs\ModuleApi\View\Templates}) with its own print styles inline, and sends the PDF with
 * {@see \SchoolOs\ModuleApi\Http\Responses::pdf()}.
 */
interface Pdf
{
    /** The PDF of the document (A4, portrait or landscape). */
    public function fromHtml(string $html, bool $landscape = false): string;
}
