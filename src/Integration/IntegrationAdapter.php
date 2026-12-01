<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * An in-process adapter (D-24): a provider that serves a function ({@see IntegrationFunction}) by implementing its port,
 * in a trusted package the installation chose to install (not a sandbox; it gets no other right than its module's).
 *
 * `$provider`: `<owner>.<name>`, the owner being the code of the module that registers it; the installation binds a
 * function's instance to it by this id. `$version`: the function's contract version it was built for (`MAJOR.MINOR`): it
 * serves a function of the same major and at least that minor. `$capabilities`: the function's optional features it
 * offers.
 */
final readonly class IntegrationAdapter
{
    /** @var list<string> */
    public array $capabilities;

    /**
     * @param class-string $adapter its class, implementing the function's port
     * @param list<string> $capabilities
     */
    public function __construct(
        public string $provider,
        public string $function,
        public string $version,
        public string $adapter,
        array $capabilities = [],
    ) {
        if (preg_match(IntegrationFunction::ID, $provider) !== 1) {
            throw new InvalidRegistration("A provider's id is <module code>.<name> (lower-case letters, digits and _): $provider");
        }
        if (preg_match(IntegrationFunction::ID, $function) !== 1) {
            throw new InvalidRegistration("The provider $provider names no function id: $function");
        }
        IntegrationFunction::version($version, "the provider $provider");
        if (preg_match('/^[A-Za-z_][A-Za-z0-9_\\\\]*$/', $adapter) !== 1) {
            throw new InvalidRegistration("The provider $provider names no adapter class: $adapter");
        }
        $this->capabilities = IntegrationFunction::capabilities($capabilities, "the provider $provider");
    }

    /** The code of the module that registers it. */
    public function owner(): string
    {
        return strstr($this->provider, '.', true) ?: '';
    }
}
