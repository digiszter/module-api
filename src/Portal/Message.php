<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * The outcome of a portal action ({@see PortalHandler::action()}), shown above the module's page: whether it succeeded,
 * its text, the anchor of the page's part it is about (the page scrolls there: `blokk-1`), and the values the page gets
 * back as its template's `$old` (what was typed into a failed form, or a question to keep open).
 */
final readonly class Message
{
    /**
     * @param array<string,string> $input
     */
    public function __construct(public bool $success, public string $text, public string $anchor = '', public array $input = [])
    {
    }

    public static function success(string $text, string $anchor = ''): self
    {
        return new self(true, $text, $anchor);
    }

    /** @param array<string,string> $input */
    public static function error(string $text, string $anchor = '', array $input = []): self
    {
        return new self(false, $text, $anchor, $input);
    }
}
