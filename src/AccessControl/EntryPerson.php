<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\AccessControl;

use SchoolOs\ModuleApi\Integration\ExternalId;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * One person of the access system's directory ({@see EntryPeople}): the stable id at the source (the one its events
 * name), the name and group the host pairs it by with a student, a teacher or a staff member, and the cards for the
 * screens. Nothing else: no birth date, no address.
 */
final readonly class EntryPerson
{
    /** The longest name part or group kept (the stored columns). */
    public const MAX_TEXT = 100;

    /** A person has at most this many cards. */
    public const MAX_CARDS = 20;

    /** @var list<string> */
    public array $cards;

    /**
     * @param string $group the source's group of the person ('' if none), e.g. a class, „Teachers”, „Guests”
     * @param array<mixed> $cards the card numbers (digits, 1-20)
     */
    public function __construct(
        public string $id,
        public string $familyName,
        public string $givenName,
        public string $group = '',
        array $cards = [],
    ) {
        if (preg_match(ExternalId::VALUE, $id) !== 1) {
            throw new InvalidInput('A személy azonosítója 1–128 nyomtatható ASCII-karakter, szóköz nélkül.');
        }
        foreach ([$familyName, $givenName, $group] as $text) {
            if (mb_strlen($text) > self::MAX_TEXT || $text !== trim($text) || preg_match('/[\x00-\x1F\x7F]/', $text) === 1) {
                throw new InvalidInput('A név és a csoport legfeljebb '.self::MAX_TEXT.' karakter, vezérlőkarakter és szélső szóköz nélkül.');
            }
        }
        if ($familyName === '' && $givenName === '') {
            throw new InvalidInput('A személynek van neve.');
        }
        if (!array_is_list($cards) || count($cards) > self::MAX_CARDS) {
            throw new InvalidInput('Egy személynek legfeljebb '.self::MAX_CARDS.' kártyája lehet.');
        }
        $list = [];
        foreach ($cards as $card) {
            if (!is_string($card) || preg_match('/^\d{1,20}$/', $card) !== 1) {
                throw new InvalidInput('A kártyaszám 1–20 számjegy.');
            }
            $list[] = $card;
        }
        $this->cards = $list;
    }

    /** @return array<string,mixed> the schema's `people` item */
    public function data(): array
    {
        return ['id' => $this->id, 'family_name' => $this->familyName, 'given_name' => $this->givenName]
            + ($this->group === '' ? [] : ['group' => $this->group]) + ($this->cards === [] ? [] : ['cards' => $this->cards]);
    }
}
