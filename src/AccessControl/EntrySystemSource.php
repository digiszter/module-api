<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\AccessControl;

/**
 * The port of the core function `core.entry_system`: the door access system's passes and, as an optional
 * capability, its person directory, vendor-neutral. A module's in-process adapter implements it
 * (`Registrar::integrationAdapter()` with this function's id and version); the host's job asks the installation's bound
 * `default` instance for the events after its cursor and hands them to the same handler as an outside sender's HTTPS
 * push (`POST /api/integration/v1/core.entry_system/<instance>`, the message's `data` is {@see EntryEvent::data()} or
 * {@see EntryPeople::data()}). Its schema: the integration
 * contract's `entry-events/`.
 */
interface EntrySystemSource
{
    /** The function's id. */
    public const FUNCTION = 'core.entry_system';

    /** The contract's version: what can break an adapter or a sender is a new major. */
    public const VERSION = '1.0';

    /** The optional capability: the source has a person directory ({@see people()}). */
    public const PEOPLE = 'people';

    /**
     * The source's events after `$cursor` (null: from the oldest it keeps), in its own order, at most a few thousand.
     * The batch's cursor is where the next call continues; the host keeps it only after every event before it was
     * committed or refused for good. The same event (the same `id`) handed over again is a duplicate.
     */
    public function events(?string $cursor): EntryEventBatch;

    /** The person directory, asked only with the {@see PEOPLE} capability. */
    public function people(): EntryPeople;
}
