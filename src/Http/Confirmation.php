<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Http;

/**
 * The staff application's confirmation dialog ({@see Responses::confirm()}): a title, a question, and the button that
 * sends the action (htmx: `$method` to `$actionUrl`, the answer swapped into `$target`, the fields of `$include` and the
 * values of `$vals` sent along). With a `$blockedReason` the action cannot be done: the dialog says why and has no
 * button. `$danger` paints the button red (a deletion, an irreversible step).
 */
final readonly class Confirmation
{
    /**
     * @param array<string,string> $vals
     */
    public function __construct(
        public string $title,
        public string $text,
        public string $actionUrl,
        public string $target,
        public string $swap = 'innerHTML',
        public ?string $include = null,
        public string $confirmLabel = 'Igen, törlöm',
        public string $icon = 'trash3',
        public ?string $blockedReason = null,
        public array $vals = [],
        public string $method = 'post',
        public bool $danger = true,
    ) {
    }
}
