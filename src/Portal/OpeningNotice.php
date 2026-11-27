<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * A news letter to the students when something of the module opens (a sign-up): whether it is open now, the grades it
 * is for, the subject and the body (a template with `{name}` placeholders; the host fills `{keresztnev}` and `{link}`,
 * the module `$values`) and the portal path it is about. The host sends it once to every student of the grades when it
 * opens, on the general channel, following the module's live mail switch ({@see OpeningNoticeSource}).
 */
final readonly class OpeningNotice
{
    /**
     * @param list<int> $grades
     * @param array<string,string> $values
     */
    public function __construct(
        public bool $open,
        public array $grades,
        public string $subject,
        public string $body,
        public string $url,
        public array $values = [],
    ) {
    }
}
