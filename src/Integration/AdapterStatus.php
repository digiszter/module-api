<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

/**
 * A function instance's adapter as the host sees it now: `$reason` is '' when it is usable, else one of
 * {@see AdapterUnavailable}'s reasons. A switched-off or unbound one is `disabled` (no fault, D-23); the others are faults
 * of the installation (`unhealthy`).
 */
final readonly class AdapterStatus
{
    public function __construct(
        public string $function,
        public string $instance,
        public string $provider,
        public string $reason = '',
    ) {
    }

    public function available(): bool
    {
        return $this->reason === '';
    }

    /** The health state of D-23: `healthy`, `disabled` (switched off or not bound) or `unhealthy`. */
    public function health(): string
    {
        return match ($this->reason) {
            '' => 'healthy',
            AdapterUnavailable::UNBOUND, AdapterUnavailable::DISABLED => 'disabled',
            default => 'unhealthy',
        };
    }
}
