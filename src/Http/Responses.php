<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Http;

use Psr\Http\Message\ResponseInterface;

/**
 * The staff application's responses to htmx and script requests (port): HTML fragments of the module's templates, the
 * toasts and events the application's script reacts to, the refusals (logged and counted by the host) and the
 * application's dialogs. A page is rendered by the {@see Page}.
 */
interface Responses
{
    /** Event of {@see event()}: a list of the page reloads itself (after a change in a dialog). */
    public const LIST_CHANGED = 'dg:list-changed';

    /**
     * An HTML fragment: the module's template (it gets the `$data` keys as variables and `$view`).
     *
     * @param array<string,mixed> $data
     */
    public function fragment(string $template, array $data = [], int $status = 200): ResponseInterface;

    /** The response with a toast (`ok`, `error`, `info`); a later toast on the same response replaces it. */
    public function toast(ResponseInterface $response, string $type, string $text): ResponseInterface;

    /** The response with an event for the page's script ({@see LIST_CHANGED}). */
    public function event(ResponseInterface $response, string $event): ResponseInterface;

    /** An empty response that loads another page. */
    public function redirect(string $path): ResponseInterface;

    /** The confirmation dialog of an action. */
    public function confirm(Confirmation $confirmation): ResponseInterface;

    /**
     * JSON (an API answer).
     *
     * @param array<mixed> $data
     */
    public function json(array $data, int $status = 200): ResponseInterface;

    /**
     * A spreadsheet download: the page's spreadsheet script ({@see Page::SPREADSHEET_DOWNLOAD}) makes the `.xlsx` file
     * of it, one sheet per key.
     *
     * @param array<string,list<list<scalar|null>>> $sheets sheet name → rows, the header first
     */
    public function spreadsheet(string $fileName, array $sheets): ResponseInterface;

    /** A PDF ({@see \SchoolOs\ModuleApi\Documents\Pdf}), opened in the browser (inline) under the name `$fileName`. */
    public function pdf(string $pdf, string $fileName): ResponseInterface;

    /** No permission (403, logged as a refusal): an error toast with the message. */
    public function forbidden(string $message = 'Nincs jogosultság a művelethez.', string $rule = ''): ResponseInterface;

    /** No such item (404): an error toast with the message. */
    public function notFound(string $message = 'Nincs ilyen elem.'): ResponseInterface;

    /** Wrong input (422): an error toast with the message. */
    public function invalid(string $message): ResponseInterface;

    /** The response, left out of the usage statistics (a list the page polls). */
    public function uncounted(ResponseInterface $response): ResponseInterface;
}
