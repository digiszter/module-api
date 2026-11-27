<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A setting the module's officers edit in the application ({@see EditableSettings}): a switch, a one-line text, a text
 * template (minimal Markdown with `{placeholders}`), an e-mail address, a number, a day (`Y-m-d`), a time of day
 * (`HH:MM`), a set of grades (stored as a compact range, `7-9,11-12`) or a choice of options (fixed, or given by the
 * module at run time, {@see ChoiceOptions}), with its label, its default and one sentence of help. The stored value is a
 * string ('1'/'0' for a switch). A switch with a day and a time to switch it is a {@see TimedSwitch}.
 *
 * Two keys have a meaning for the host: {@see LIVE_MAIL} (the module's notifications go to their recipients only while
 * it is on) and {@see TEST_ADDRESS} (where they go while it is off), {@see \SchoolOs\ModuleApi\Notification\Notification}.
 */
final readonly class Field
{
    public const TOGGLE = 'toggle';
    public const TEXT = 'text';
    public const TEMPLATE = 'template';
    public const EMAIL = 'email';
    public const NUMBER = 'number';
    public const DATE = 'date';
    public const TIME = 'time';
    public const GRADES = 'grades';
    public const CHOICE = 'choice';
    public const LIMIT = 'limit';
    public const MULTIPLE = 'multiple';

    public const LIVE_MAIL = 'eles_level';
    public const TEST_ADDRESS = 'teszt_email';

    /**
     * @param list<string> $placeholders the `{name}`s a text may use
     * @param array<array-key,string> $options a choice's options (stored value → label), a grade field's offered grades
     * @param class-string<ChoiceOptions>|null $optionsFrom the handler giving a choice's options at run time
     * @param string $unit a limit's unit („tevékenység”)
     * @param string $follows the key of the first field of a from–to pair this one is the second of ({@see follows()})
     */
    private function __construct(
        public string $key,
        public string $type,
        public string $label,
        public string $default,
        public string $description = '',
        public array $placeholders = [],
        public int $min = 0,
        public int $max = 0,
        public array $options = [],
        public ?string $optionsFrom = null,
        public string $unit = '',
        public string $follows = '',
    ) {
        if (preg_match('/^[a-z][a-z0-9_]{0,59}$/', $key) !== 1) {
            throw new InvalidRegistration("A setting's key is lower-case letters, digits and _: $key");
        }
        if (trim($label) === '') {
            throw new InvalidRegistration("The setting $key has no label");
        }
    }

    /**
     * The second field of a from–to pair (two days or two times): the form moves it with the first field (`$key`), so the
     * span stays.
     */
    public function follows(string $key): self
    {
        return new self($this->key, $this->type, $this->label, $this->default, $this->description, $this->placeholders, $this->min,
            $this->max, $this->options, $this->optionsFrom, $this->unit, $key);
    }

    public static function toggle(string $key, string $label, bool $default, string $description = ''): self
    {
        return new self($key, self::TOGGLE, $label, $default ? '1' : '0', $description);
    }

    /** @param list<string> $placeholders */
    public static function text(string $key, string $label, string $default, string $description = '', array $placeholders = []): self
    {
        return new self($key, self::TEXT, $label, $default, $description, $placeholders);
    }

    /** @param list<string> $placeholders */
    public static function template(string $key, string $label, string $default, string $description = '', array $placeholders = []): self
    {
        return new self($key, self::TEMPLATE, $label, $default, $description, $placeholders);
    }

    public static function email(string $key, string $label, string $default = '', string $description = ''): self
    {
        return new self($key, self::EMAIL, $label, $default, $description);
    }

    public static function number(string $key, string $label, int $default, int $min, int $max, string $description = ''): self
    {
        if ($min > $max || $default < $min || $default > $max) {
            throw new InvalidRegistration("The setting $key needs min ≤ default ≤ max");
        }
        return new self($key, self::NUMBER, $label, (string) $default, $description, [], $min, $max);
    }

    public static function date(string $key, string $label, string $default = '', string $description = ''): self
    {
        return new self($key, self::DATE, $label, $default, $description);
    }

    public static function time(string $key, string $label, string $default, string $description = ''): self
    {
        if (preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $default) !== 1) {
            throw new InvalidRegistration("The setting $key needs a default time HH:MM");
        }
        return new self($key, self::TIME, $label, $default, $description);
    }

    /** @param list<int> $offered the grades one may tick */
    public static function grades(string $key, string $label, string $default, string $description = '', array $offered = [5, 6, 7, 8, 9, 10, 11, 12]): self
    {
        $options = [];
        foreach ($offered as $grade) {
            $options[(string) $grade] = $grade.'.';
        }
        return new self($key, self::GRADES, $label, $default, $description, [], 0, 0, $options);
    }

    /**
     * A choice of fixed options, or of the options a handler of the module gives at run time (`$options` a class-string
     * of a {@see ChoiceOptions}).
     *
     * @param array<array-key,string>|class-string<ChoiceOptions> $options stored value → label
     */
    public static function choice(string $key, string $label, array|string $options, string $default = '', string $description = ''): self
    {
        return is_string($options)
            ? new self($key, self::CHOICE, $label, $default, $description, [], 0, 0, [], $options)
            : new self($key, self::CHOICE, $label, $default, $description, [], 0, 0, array_map('strval', $options));
    }

    /**
     * An upper limit with a switch: switched off it stores 0 (no limit, also as `$default`), on a number of `$unit`s from
     * 1 to `$max` („legfeljebb 3 tevékenység”).
     */
    public static function limit(string $key, string $label, int $default, int $max, string $unit, string $description = ''): self
    {
        if ($max < 1 || $default < 0 || $default > $max) {
            throw new InvalidRegistration("The setting $key needs 0 ≤ default ≤ max, max ≥ 1");
        }
        return new self($key, self::LIMIT, $label, (string) $default, $description, [], 1, $max, [], null, $unit);
    }

    /**
     * Several of fixed options, or of the options a handler of the module gives at run time (`$options` a class-string of
     * a {@see ChoiceOptions}); stored one value a line ({@see EditableSettings::get()}).
     *
     * @param array<array-key,string>|class-string<ChoiceOptions> $options stored value → label
     */
    public static function multiple(string $key, string $label, array|string $options, string $default = '', string $description = ''): self
    {
        return is_string($options)
            ? new self($key, self::MULTIPLE, $label, $default, $description, [], 0, 0, [], $options)
            : new self($key, self::MULTIPLE, $label, $default, $description, [], 0, 0, array_map('strval', $options));
    }
}
