<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Files;

/**
 * The module's file storage (port): a directory of its own outside the web root, for files the users upload. The module
 * names and serves the files itself (after its own permission check); the host keeps the directory with the
 * installation's data and its backups.
 */
interface FileStore
{
    /** The absolute path of the module's directory (it may not exist yet: create it before the first write). */
    public function directory(): string;
}
