<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Printing;

/**
 * The port of the core function `core.printers`: the printers' cumulative counters per account,
 * vendor-neutral. A module's in-process adapter implements it (`Registrar::integrationAdapter()` with this function's id
 * and version); the host's evening job asks the installation's bound `default` instance for its snapshots and hands
 * them to the same handler as an outside sender's HTTPS push (`POST /api/integration/v1/core.printers/<instance>`,
 * the message's `data` is {@see PrintCounterSnapshot::data()}). Its schema: the integration
 * contract's `print-counters/`.
 */
interface PrintersSource
{
    /** The function's id. */
    public const FUNCTION = 'core.printers';

    /** The contract's version: what can break an adapter or a sender is a new major. */
    public const VERSION = '1.0';

    /** The optional capability: the source counts copies too (black and white, colour). */
    public const COPY = 'copy';

    /** The optional capability: the source counts scanned pages too. */
    public const SCAN = 'scan';

    /**
     * The source's current snapshots, one per device. The same snapshot (the same `id`) handed over again is a
     * duplicate; an older reading never overwrites a newer one.
     *
     * @return list<PrintCounterSnapshot>
     */
    public function snapshots(): array;
}
