<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * The shape of one key of a module's block in the settings (`modules.<name>.<key>`): a type, its limits, a default and a
 * description. Only data: the host turns it into its settings schema, checks the installation's value at every start
 * and documents it in the generated sample and JSON schema. Immutable: every modifier returns a new instance.
 *
 *   Setting::integer(1, 3660)->default(365)->describe('days a note is kept')
 */
final readonly class Setting
{
    public const STRING = 'string';
    public const INTEGER = 'integer';
    public const BOOLEAN = 'boolean';
    public const CHOICE = 'choice';
    public const LIST = 'list';

    /**
     * @param list<string|int> $choices
     */
    private function __construct(
        public string $type,
        public ?int $min = null,
        public ?int $max = null,
        public array $choices = [],
        public ?Setting $item = null,
        public bool $required = false,
        public bool $hasDefault = false,
        public mixed $default = null,
        public string $description = '',
        public bool $hasExample = false,
        public mixed $example = null,
        public ?string $pattern = null,
        public bool $nonEmpty = false,
        public ?string $formerly = null,
    ) {
    }

    public static function string(): self
    {
        return new self(self::STRING);
    }

    public static function integer(?int $min = null, ?int $max = null): self
    {
        if ($min !== null && $max !== null && $min > $max) {
            throw new InvalidRegistration("An integer setting's minimum ($min) is above its maximum ($max)");
        }
        return new self(self::INTEGER, min: $min, max: $max);
    }

    public static function boolean(): self
    {
        return new self(self::BOOLEAN);
    }

    public static function choice(string|int ...$values): self
    {
        if ($values === []) {
            throw new InvalidRegistration('A choice setting needs at least one value');
        }
        return new self(self::CHOICE, choices: array_values($values));
    }

    public static function listOf(Setting $item): self
    {
        return new self(self::LIST, item: $item);
    }

    /** The key must be in the block (no default then). */
    public function required(): self
    {
        if ($this->formerly !== null) {
            throw new InvalidRegistration("A setting read from its former place ({$this->formerly}) is not required");
        }
        return $this->with(['required' => true, 'hasDefault' => false, 'default' => null]);
    }

    /** The value when the key is missing. */
    public function default(mixed $value): self
    {
        return $this->with(['required' => false, 'hasDefault' => true, 'default' => $value]);
    }

    /** One line for the sample settings file and the JSON schema. */
    public function describe(string $text): self
    {
        return $this->with(['description' => $text]);
    }

    /** A sample value for the sample settings file (instead of the default). */
    public function example(mixed $value): self
    {
        return $this->with(['hasExample' => true, 'example' => $value]);
    }

    /** A string setting's PCRE pattern (with delimiters). */
    public function pattern(string $pattern): self
    {
        if ($this->type !== self::STRING || @preg_match($pattern, '') === false) {
            throw new InvalidRegistration("A pattern is a valid PCRE pattern of a string setting: $pattern");
        }
        return $this->with(['pattern' => $pattern]);
    }

    /** A string or list setting must not be empty. */
    public function nonEmpty(): self
    {
        return $this->with(['nonEmpty' => true]);
    }

    /**
     * Where an installation kept this value before the module had its own key (a converted module whose setting was the
     * host's): the dotted path of a key of a former integration block, `integrations.<name>.<key>`. While the module's
     * block lacks the key, the host reads the value from there (not while that block's `enabled` is false), says in its
     * settings check that it moved, and keeps accepting the old block, so an installation's settings need no change on
     * the day of the update.
     */
    public function formerly(string $path): self
    {
        if (preg_match('/^integrations\.[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/', $path) !== 1 || $this->required) {
            throw new InvalidRegistration("A former place is a key of an integration block (integrations.<name>.<key>) of a setting that is not required: $path");
        }
        return $this->with(['formerly' => $path]);
    }

    /** @param array{required?:bool,hasDefault?:bool,default?:mixed,description?:string,hasExample?:bool,example?:mixed,pattern?:string,nonEmpty?:bool,formerly?:string} $changes */
    private function with(array $changes): self
    {
        return new self($this->type, $this->min, $this->max, $this->choices, $this->item,
            $changes['required'] ?? $this->required,
            $changes['hasDefault'] ?? $this->hasDefault,
            array_key_exists('default', $changes) ? $changes['default'] : $this->default,
            $changes['description'] ?? $this->description,
            $changes['hasExample'] ?? $this->hasExample,
            array_key_exists('example', $changes) ? $changes['example'] : $this->example,
            $changes['pattern'] ?? $this->pattern,
            $changes['nonEmpty'] ?? $this->nonEmpty,
            $changes['formerly'] ?? $this->formerly,
        );
    }
}
