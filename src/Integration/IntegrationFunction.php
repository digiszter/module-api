<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A function of the integration contract (D-24): what the installation does with an outside system, independent of
 * its vendor. The function's owner defines its port (an interface of typed methods and value objects, the in-process
 * form) and, for pushed messages, the handler they go to ({@see InboundHandler}, the HTTPS form; the in-process
 * adapters' records go through the same handler, one semantics). Its adapters ({@see IntegrationAdapter}) translate a
 * vendor's system to it; which one serves an installation is the installation's explicit choice, never a fallback.
 *
 * `$id`: `<owner>.<name>`, the owner being the code of the module that registers it (`example_notes.note_feed`).
 * `$version`: `MAJOR.MINOR` of the contract: a change an adapter or a sender could break on is a new major.
 * `$capabilities`: the optional features an adapter may offer (lower-case letters, digits and _); a caller asks for
 * the ones it needs, and an adapter without them is not used for that call.
 */
final readonly class IntegrationFunction
{
    /** The shape of a function's or a provider's id: `<owner>.<name>`. */
    public const ID = '/^[a-z][a-z0-9_]{1,39}\.[a-z][a-z0-9_]{1,59}$/';

    /** The shape of a capability's name. */
    public const CAPABILITY = '/^[a-z][a-z0-9_]{0,39}$/';

    /** The shape of a contract version: `MAJOR.MINOR`. */
    public const VERSION = '/^(0|[1-9][0-9]{0,3})\.(0|[1-9][0-9]{0,3})$/';

    /** @var list<string> */
    public array $capabilities;

    /**
     * @param class-string $port the interface an in-process adapter implements
     * @param list<string> $capabilities
     * @param ?class-string<InboundHandler> $inbound the handler of the pushed messages; null: nothing is pushed to it
     */
    public function __construct(
        public string $id,
        public string $version,
        public string $port,
        array $capabilities = [],
        public ?string $inbound = null,
        public string $description = '',
    ) {
        if (preg_match(self::ID, $id) !== 1) {
            throw new InvalidRegistration("An integration function's id is <module code>.<name> (lower-case letters, digits and _): $id");
        }
        self::version($version, "the function $id");
        if (preg_match('/^[A-Za-z_][A-Za-z0-9_\\\\]*$/', $port) !== 1) {
            throw new InvalidRegistration("The function $id names no port interface: $port");
        }
        $this->capabilities = self::capabilities($capabilities, "the function $id");
    }

    /** The code of the module that owns it. */
    public function owner(): string
    {
        return strstr($this->id, '.', true) ?: '';
    }

    public function major(): int
    {
        return self::version($this->version, $this->id)[0];
    }

    public function minor(): int
    {
        return self::version($this->version, $this->id)[1];
    }

    /**
     * A contract version's two numbers.
     *
     * @return array{int,int}
     */
    public static function version(string $version, string $of): array
    {
        if (preg_match(self::VERSION, $version, $match) !== 1) {
            throw new InvalidRegistration("The version of $of is MAJOR.MINOR: $version");
        }
        return [(int) $match[1], (int) $match[2]];
    }

    /**
     * @param list<string> $capabilities
     * @return list<string>
     */
    public static function capabilities(array $capabilities, string $of): array
    {
        foreach ($capabilities as $capability) {
            if (preg_match(self::CAPABILITY, $capability) !== 1) {
                throw new InvalidRegistration("A capability of $of is lower-case letters, digits and _: $capability");
            }
        }
        if (count(array_unique($capabilities)) !== count($capabilities)) {
            throw new InvalidRegistration("A capability of $of is listed twice");
        }
        return $capabilities;
    }
}
