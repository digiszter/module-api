<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

/**
 * The module's settings (port): the values of its block in the settings, checked at startup against what it registered
 * ({@see \SchoolOs\ModuleApi\Registrar::setting()}), with the defaults filled in. Reading a key the module did not
 * register is a programming error ({@see \OutOfBoundsException}).
 */
interface Settings
{
    public function get(string $name): mixed;

    public function integer(string $name): int;

    public function string(string $name): string;

    public function boolean(string $name): bool;
}
