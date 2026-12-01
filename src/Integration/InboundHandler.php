<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

/**
 * The business side of a function's pushed messages (D-24), the one place they are handled, whichever form they came
 * in: the host's HTTPS API for an outside middleware, or an in-process adapter's records the module passes on.
 *
 * Its contract: validate and normalise the data (wrong data: {@see \SchoolOs\ModuleApi\InvalidInput}); commit durably
 * and only then answer `accepted`; a message whose external id it committed before answers `duplicate` and does nothing
 * again; a passing fault (a lock, a busy database) is `transient`. It keeps only what the function needs.
 */
interface InboundHandler
{
    public function receive(InboundMessage $message): Outcome;
}
