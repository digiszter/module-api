<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

/**
 * The outcome of a code request ({@see CodeLogin::request()}): refused (a network address that tried too much:
 * {@see $message} says so; an address asking again too early: {@see $wait} seconds), sent to nobody (an unknown address
 * or a subject the host holds back; answer as if it were sent), or a {@see $code} the module sends to {@see $subject}.
 */
final readonly class CodeRequest
{
    public const BLOCKED = 'blocked';
    public const WAIT = 'wait';
    public const SENT_NONE = 'none';
    public const CODE = 'code';

    public function __construct(
        public string $outcome,
        public string $code = '',
        public string $subject = '',
        public int $wait = 0,
        public string $message = '',
    ) {
    }
}
