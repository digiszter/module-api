<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi;

/**
 * A School OS module: the one class the host knows it by. A Composer package of the type `school-os-module` names it in
 * `extra.school-os-module.module`; a module built into the installation is listed in the host's module list.
 *
 * The host calls {@see manifest()} and {@see register()} at startup, checks every registration against the core and the
 * other modules (a collision is a startup error, the module never runs half registered), and builds the module's classes
 * itself: their constructors take only this API's ports, the PSR interfaces the host binds, the module's own classes and
 * scalars of none. Both methods must be cheap and side-effect-free: no database, no file, no network.
 */
interface Module
{
    /** What the module is: its name and what it owns. */
    public function manifest(): Manifest;

    /** Everything the module adds to the installation, one typed registration each. */
    public function register(Registrar $registrar): void;
}
