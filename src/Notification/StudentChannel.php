<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A channel of the student notifications the module sends on ({@see StudentNotifier}): its key (start it with the
 * module's code), its label in the student's notification settings, the portal path it is about, and the handler that
 * says whether it concerns a student (the settings show it only then). With `$news` it is listed with the school's news.
 *
 * @see StudentChannelRelevance
 */
final readonly class StudentChannel
{
    /**
     * @param class-string<StudentChannelRelevance> $relevance
     */
    public function __construct(
        public string $key,
        public string $label,
        public string $url,
        public string $relevance,
        public bool $news = false,
        public string $before = '',
    ) {
        if (preg_match('/^[a-z][a-z0-9_]{0,31}$/', $key) !== 1) {
            throw new InvalidRegistration("A student channel's key is lower-case letters, digits and _: $key");
        }
        if (trim($label) === '' || preg_match('#^/[A-Za-z0-9_\-/]*$#', $url) !== 1) {
            throw new InvalidRegistration("The student channel $key needs a label and a portal path");
        }
    }
}
