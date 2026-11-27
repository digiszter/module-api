<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * A parent portal module's behaviour ({@see ParentPortalModule}). The host builds it for each request; the frame
 * handles the login, the CSRF token and the redirect after an action. A matter of a child is the child's: any of the
 * child's parents who may act for them sees and settles it.
 */
interface ParentPortalHandler
{
    /** Whether the module is for this parent now (its tile and page show only then). */
    public function concerns(ParentVisitor $visitor): bool;

    public function tile(ParentVisitor $visitor): Tile;

    public function page(ParentVisitor $visitor): PortalPage;

    /**
     * A form posted on the module's page (its `action` field), with the other fields.
     *
     * @param array<string,mixed> $input
     * @return ?Message null: not an action of this module (the page is shown again without a message)
     */
    public function action(ParentVisitor $visitor, string $action, array $input): ?Message;
}
