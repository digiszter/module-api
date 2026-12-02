<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * The function instance an in-process adapter was built for (D-24): when a module asks for the adapter of an instance
 * ({@see Adapters::adapter()}), the host builds the provider's class in its own module's container with this bound, so
 * an adapter that takes it in its constructor serves the instance it was called for and sends its calls under it
 * ({@see OutboundHttp::send()} with `$instance`). One installed adapter may so serve several instances of a function,
 * each with its own binding (credentials, endpoints, token grant). Only an adapter being built for a call has it: no
 * other class of a module can take it.
 *
 * An adapter that does not take it works as before, with the instance it names itself.
 */
final readonly class BoundInstance
{
    public function __construct(public string $function, public string $instance)
    {
        if (preg_match(IntegrationFunction::ID, $function) !== 1) {
            throw new InvalidInput("Az integrációs funkció azonosítója érvénytelen: $function");
        }
        if (preg_match(ExternalId::SOURCE, $instance) !== 1) {
            throw new InvalidInput("Az integrációs példány neve érvénytelen: $instance");
        }
    }
}
