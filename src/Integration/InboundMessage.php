<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

/**
 * One pushed message of a function (D-24): its external id (the source is the function instance it came through, set by
 * the host, never by the sender), when it happened at the source, and its data, the decoded JSON object of the
 * function's schema. The function's handler turns `$data` into its typed value objects; wrong data is
 * {@see \SchoolOs\ModuleApi\InvalidInput} (a permanent outcome).
 */
final readonly class InboundMessage
{
    /**
     * @param array<string,mixed> $data
     */
    public function __construct(
        public ExternalId $id,
        public \DateTimeImmutable $occurredAt,
        public array $data,
    ) {
    }
}
