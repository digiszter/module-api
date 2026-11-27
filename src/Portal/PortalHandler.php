<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * A student portal module's behaviour ({@see StudentPortalModule}). The host builds it for each request; the frame
 * handles the login, the CSRF token and the redirect after an action.
 */
interface PortalHandler
{
    /** Whether the module is for this student now (its tile and page show only then). */
    public function concerns(Visitor $visitor): bool;

    public function tile(Visitor $visitor): Tile;

    public function page(Visitor $visitor): PortalPage;

    /**
     * A form posted on the module's page (its `action` field), with the other fields.
     *
     * @param array<string,mixed> $input
     * @return ?Message null: not an action of this module (the page is shown again without a message)
     */
    public function action(Visitor $visitor, string $action, array $input): ?Message;
}
