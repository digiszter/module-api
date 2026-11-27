<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * The portal visitor's login session as the module's portal handler sees it (port; a portal request only, elsewhere
 * nothing is first and the address and the query are empty): to note something once per login (the module's own login
 * log), the visitor's network address for it, and the page address's parameters (the page's filter links).
 */
interface VisitorSession
{
    /** True the first time the module asks for `$mark` in this login session, false afterwards. */
    public function firstTime(string $mark): bool;

    /** The visitor's network address (IPv4 or IPv6), as the host's own logs record it. */
    public function clientAddress(): string;

    /**
     * A parameter of the page's address (`?nap=kedd`: a filter link of the module's page, without JavaScript); '' when it
     * is missing or not a single value.
     */
    public function query(string $name): string;
}
