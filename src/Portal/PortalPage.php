<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Portal;

/**
 * A module's page on the portal: its title and its template (an absolute path of the module's PHP file) with the
 * template's variables. The frame adds the header, the "back to the start page" button and the message of the last
 * action; the template gets `$view` ({@see \SchoolOs\ModuleApi\View\View}), `$visitor` ({@see Visitor}, on the parent portal {@see ParentVisitor}) and `$old` (the
 * last action's {@see Message::$input}, else empty) too. The module's stylesheets on the portal come with
 * {@see \SchoolOs\ModuleApi\Registrar::portalStylesheet()}.
 */
final readonly class PortalPage
{
    /**
     * @param array<string,mixed> $data
     */
    public function __construct(public string $title, public string $template, public array $data = [])
    {
    }
}
