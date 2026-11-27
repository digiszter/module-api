<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests\Fixture;

use SchoolOs\ModuleApi\Portal\Message;
use SchoolOs\ModuleApi\Portal\PortalHandler;
use SchoolOs\ModuleApi\Portal\PortalPage;
use SchoolOs\ModuleApi\Portal\Tile;
use SchoolOs\ModuleApi\Portal\Visitor;

final class SamplePortal implements PortalHandler
{
    public function concerns(Visitor $visitor): bool
    {
        return true;
    }

    public function tile(Visitor $visitor): Tile
    {
        return new Tile('Minta', '');
    }

    public function page(Visitor $visitor): PortalPage
    {
        return new PortalPage('Minta', __FILE__);
    }

    public function action(Visitor $visitor, string $action, array $input): ?Message
    {
        return null;
    }
}
