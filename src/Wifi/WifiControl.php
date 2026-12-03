<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Wifi;

/**
 * The port of the core function `core.wifi`: the school's room networks switched on and off by the
 * school's own plan, vendor-neutral. The host owns the plan (who asked for which room when), the adapter only brings
 * the designated networks to the desired state and reports what it sees; no vendor's names, ids or formats cross it.
 *
 * One semantics, two forms. In-process (a module's adapter, `Registrar::integrationAdapter()` with this function's id
 * and version): the host's job asks the bound `default` instance for a {@see report()}, hands it to the function's
 * handler, computes the desired state and calls {@see apply()}, whose report goes to the same handler. An outside
 * middleware on the school's LAN (the HTTPS form) does the same from its side, it always opens the connection:
 * `POST /api/integration/v1/core.wifi/<instance>` with a report as the message's `data` ({@see WifiReport::data()}), and
 * `GET` on the same path for the current desired state ({@see WifiDesiredState::data()}). Its messages'
 * schemas: the integration contract's `wifi-control/`.
 *
 * The adapter's duties: it changes only the networks the desired state lists (the host lists only room networks it was
 * told about, never a guest or another network) and only those its own installation allows; it applies no desired state
 * after its `validUntil` (it keeps the network as it is and asks again); it leaves a network under a local override
 * alone ({@see WifiOverride}: the host does not list it either); after a write it reads the network back and reports
 * the generation it applied; a passing fault is an {@see \SchoolOs\ModuleApi\Integration\OutboundFailure}, and nothing
 * counts as applied that it did not read back. A password never travels in a report or a log.
 */
interface WifiControl
{
    /** The function's id. */
    public const FUNCTION = 'core.wifi';

    /** The contract's version: what can break an adapter or a middleware is a new major. */
    public const VERSION = '1.0';

    /**
     * The optional capability: the device keeps the weekly windows itself. Without it the adapter switches a network by
     * the desired state's `on` and asks again by its `until`.
     */
    public const SCHEDULE = 'schedule';

    /** The optional capability: the report says whether a network is broadcasting now ({@see WifiNetwork::$onAir}). */
    public const ON_AIR = 'on_air';

    /** The optional capability, in-process only: a network's password for its join code ({@see password()}). */
    public const PASSWORDS = 'passwords';

    /** The networks the source holds and their observed state. */
    public function report(): WifiReport;

    /**
     * Brings the listed networks to the desired state (nothing else, nothing after its `validUntil`), reads them back and
     * reports them: a network applied carries the desired state's generation in {@see WifiNetwork::$appliedGeneration}.
     */
    public function apply(WifiDesiredState $desired): WifiReport;

    /**
     * A room or guest network's password for its join code (with {@see PASSWORDS}; null: none, or not supported). The
     * host shows it on a no-store page and never stores or logs it.
     */
    public function password(string $network): ?string;
}
