<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

/**
 * A letter to a student ({@see StudentNotifier}): the subject (plain text), the body (a template in minimal Markdown
 * with `{name}` placeholders filled from `$values`, as a {@see Letter}'s; the installation's `{school.…}` placeholders are
 * filled too, as in a setting's default), the portal path it is about (the push notification opens it), a reply
 * address, and `$alwaysMail` for a circular letter (e.g. a mentor's): its text is readable nowhere else and a push
 * carries only the subject, so it always goes by e-mail, the push signals beside it if the student asked for it.
 */
final readonly class StudentLetter
{
    /**
     * @param array<string,string> $values
     */
    public function __construct(
        public string $subject,
        public string $body,
        public string $url = '',
        public string $replyTo = '',
        public array $values = [],
        public bool $alwaysMail = false,
    ) {
    }
}
