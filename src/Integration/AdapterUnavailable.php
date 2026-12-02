<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

/**
 * The function instance has no usable adapter now (fail closed, D-24): `$reason` says why, the message says it in a
 * sentence (no setting's value, no secret). The caller stops that function only.
 */
final class AdapterUnavailable extends \RuntimeException
{
    /** No binding in the installation's settings. */
    public const UNBOUND = 'unbound';

    /** Its binding, its provider's module or its function's module is switched off. */
    public const DISABLED = 'disabled';

    /** The binding names a provider no installed module registers, or one of another function or form. */
    public const UNKNOWN_PROVIDER = 'unknown_provider';

    /** The provider was built for another major, or a newer minor, of the function. */
    public const INCOMPATIBLE = 'incompatible';

    /** The provider does not offer a capability the call needs. */
    public const MISSING_CAPABILITY = 'missing_capability';

    /** The restore mode holds it until its reopen (#1869). */
    public const HELD = 'held';

    /** The function is no function of the asking module (nor a core function offered to every module), or the port named is not its port. */
    public const FOREIGN = 'foreign';

    public function __construct(
        public readonly string $function,
        public readonly string $instance,
        public readonly string $reason,
        string $message,
    ) {
        parent::__construct("$function/$instance: $message");
    }
}
