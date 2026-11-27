<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Log;

use Psr\Log\LoggerInterface;

/**
 * The installation's audit log (port): who changed what, for the administrators (a record of an action, not a
 * diagnostic). The module's diagnostics go to its own channel, {@see LoggerInterface}.
 */
interface AuditLog extends LoggerInterface
{
}
