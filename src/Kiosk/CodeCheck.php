<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

/**
 * The outcome of a login with a code ({@see CodeLogin::verify()}): logged in as {@see $subject}, or refused with the
 * visitor's {@see $message} and the HTTP status of the refusal (429: the network address tried too much; 200: a wrong,
 * spent or paused code, which the kiosk's page shows beside the form).
 */
final readonly class CodeCheck
{
    public function __construct(public bool $ok, public string $subject = '', public string $message = '', public int $status = 200)
    {
    }
}
