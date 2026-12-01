<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

/**
 * An outbound call that got no answer ({@see OutboundHttp}): its outcome says whether it may be tried again
 * (`transient`: nothing went out), must not be (`permanent`: refused by the allowlist or the address rules), or may
 * have reached the other side (`uncertain`: reconcile before trying again).
 */
final class OutboundFailure extends \RuntimeException
{
    public function __construct(public readonly Outcome $outcome)
    {
        parent::__construct($outcome->kind.': '.$outcome->reason);
    }
}
