<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalCalendar;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * Which calendar of the provider: a person's own one ({@see personal()}, by their e-mail address, written in their name:
 * the {@see CalendarProvider::PERSONAL} capability) or a shared one ({@see shared()}, by the provider's own id of it,
 * e.g. a booking label's or the porter's calendar, as the installation's settings name it). The same key in two
 * calendars is two events.
 */
final readonly class CalendarRef
{
    public const PERSONAL = 'personal';
    public const SHARED = 'shared';

    /** The shape of a shared calendar's id: 1-255 printable ASCII characters, no space. */
    public const SHARED_ID = '/^[\x21-\x7E]{1,255}$/';

    private function __construct(public string $kind, public string $id)
    {
    }

    /** A person's own calendar, by their e-mail address (compared without case). */
    public static function personal(string $account): self
    {
        $account = strtolower(trim($account));
        if (strlen($account) > 254 || filter_var($account, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidInput('A személyes naptár egy e-mail-cím.');
        }
        return new self(self::PERSONAL, $account);
    }

    /** A shared calendar, by the provider's id of it. */
    public static function shared(string $calendar): self
    {
        if (preg_match(self::SHARED_ID, $calendar) !== 1) {
            throw new InvalidInput('A közös naptár azonosítója 1–255 nyomtatható ASCII-karakter, szóköz nélkül.');
        }
        return new self(self::SHARED, $calendar);
    }

    /** `<kind>:<id>`: one calendar, as the host keeps its state by it. */
    public function key(): string
    {
        return $this->kind.':'.$this->id;
    }

    public function equals(self $other): bool
    {
        return $this->key() === $other->key();
    }
}
