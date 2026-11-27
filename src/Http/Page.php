<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Http;

use Psr\Http\Message\ResponseInterface;

/**
 * The staff application's page frame (port): the header, the menu with the module's main module, the page title bar,
 * and the module's own template inside. The template is a PHP file of the module; it gets the `$data` keys as variables
 * and `$view` ({@see \SchoolOs\ModuleApi\View\View}) for escaping and the module's static files.
 *
 * Scripts: a module's own (relative to its static files) or one of the application's ({@see HTMX},
 * {@see SPREADSHEET_DOWNLOAD}, {@see SPREADSHEET_UPLOAD}).
 */
interface Page
{
    /** htmx: `hx-get`/`hx-post` fragments, the application's dialogs and toasts. */
    public const HTMX = 'host:htmx';

    /** Turns a {@see Responses::spreadsheet()} answer into an `.xlsx` download (`data-xlsx-download`). */
    public const SPREADSHEET_DOWNLOAD = 'host:spreadsheet-download';

    /** Reads an `.xlsx` file in the browser and posts its sheets as JSON (`data-xlsx-upload`). */
    public const SPREADSHEET_UPLOAD = 'host:spreadsheet-upload';

    /**
     * A framed page with status 200; the template writes only the page's body (no title bar).
     *
     * @param string $title the page title (title bar and browser tab)
     * @param string $template absolute path of the module's template
     * @param array<string,mixed> $data the template's variables
     * @param list<string> $styles the module's stylesheets, relative to its static files (`notes.css`)
     * @param list<string> $scripts the module's scripts, relative to its static files, or the application's
     */
    public function render(string $title, string $template, array $data = [], array $styles = [], array $scripts = []): ResponseInterface;

    /**
     * A framed page with status 200 whose template writes the title bar too: a `.page-header` element with
     * `$view->heading($title)` and its tools, then the `.page` element.
     *
     * @param array<string,mixed> $data
     * @param list<string> $styles
     * @param list<string> $scripts
     */
    public function renderBody(string $template, array $data = [], array $styles = [], array $scripts = []): ResponseInterface;

    /** The framed "no permission" page, status 403. */
    public function forbidden(): ResponseInterface;

    /** The framed "no such page" page, status 404. */
    public function notFound(): ResponseInterface;
}
