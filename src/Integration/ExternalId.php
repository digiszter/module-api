<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * An outside system's stable id of a record, in the namespace of its source (D-24): `$source` is the function instance
 * it came through (the installation's explicit assignment), `$value` the outside system's own id. Two sources never
 * collide; a record seen again by the same key is the same record (a function's handler is idempotent by {@see key()}).
 */
final readonly class ExternalId
{
    /** The shape of a function instance's name (the source). */
    public const SOURCE = '/^[a-z][a-z0-9_]{0,39}$/';

    /** The shape of an outside id: 1-128 printable ASCII characters, no space. */
    public const VALUE = '/^[\x21-\x7E]{1,128}$/';

    public function __construct(public string $source, public string $value)
    {
        if (preg_match(self::SOURCE, $source) !== 1) {
            throw new InvalidInput("Az integrációs forrás neve érvénytelen: $source");
        }
        if (preg_match(self::VALUE, $value) !== 1) {
            throw new InvalidInput('A külső azonosító 1–128 nyomtatható ASCII-karakter, szóköz nélkül.');
        }
    }

    /** `<source>:<value>`: what a handler stores and finds a record again by. */
    public function key(): string
    {
        return $this->source.':'.$this->value;
    }
}
