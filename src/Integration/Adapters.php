<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

/**
 * The adapters of the module's own functions (D-24), as the installation bound them: one provider per function instance,
 * named in the installation's settings (`adapters.<function>.<instance>`), never chosen by the code and never a fallback
 * to another one. A missing, switched-off or incompatible adapter, one without a needed capability, or one the restore
 * mode holds is refused ({@see AdapterUnavailable}): only that function stops, nothing else.
 *
 * A module asks for its own functions only, and for a core function the core offers to every module (one of public,
 * read-only data, e.g. `core.website_feed`); the core's other functions are the core's own.
 */
interface Adapters
{
    /** The instance of a function that has only one. */
    public const DEFAULT = 'default';

    /**
     * The adapter bound to the function's instance, built by the host in its own module's container with that instance
     * bound ({@see BoundInstance}): an adapter serving several instances knows which one it serves.
     *
     * @template T of object
     * @param class-string<T> $port the function's port
     * @param list<string> $needs the capabilities this call needs
     * @return T
     * @throws AdapterUnavailable
     */
    public function adapter(string $function, string $port, string $instance = self::DEFAULT, array $needs = []): object;

    /**
     * Whether the function's instance has a usable adapter, and why not (for a module's own status line; a switched-off
     * or unbound one is no fault).
     *
     * @param list<string> $needs
     */
    public function status(string $function, string $instance = self::DEFAULT, array $needs = []): AdapterStatus;
}
