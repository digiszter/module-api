<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

/**
 * One notification's text ({@see StaffNotifier}): the subject (plain text), the body (a template in minimal Markdown:
 * paragraphs, `**bold**`, `*italic*`, `- ` lists, `[label](url)` links) with `{name}` placeholders filled from
 * `$values` (escaped; a placeholder without a value stays as written) and the path of the page it is about (the
 * in-application notification links there). `$tables`: a placeholder's first place in the body takes a table
 * ({@see LetterTable}), the text before and after it rendered as the rest.
 */
final readonly class Letter
{
    /**
     * @param array<string,string> $values
     * @param array<string,LetterTable> $tables placeholder name → its table
     */
    public function __construct(
        public string $subject,
        public string $body,
        public array $values = [],
        public string $link = '',
        public array $tables = [],
    ) {
    }
}
