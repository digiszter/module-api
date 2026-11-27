<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Setup;

/** The check of a setup requirement ({@see Requirement}), built by the host like the module's other classes. */
interface RequirementCheck
{
    public function check(): Status;
}
