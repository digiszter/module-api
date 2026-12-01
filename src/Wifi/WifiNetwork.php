<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Wifi;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * One network of a source, as the adapter sees it now.
 *
 * - `$id`: its stable id at the source (1-64 printable ASCII characters; the vendor's own id or any name that stays);
 * - `$name`: the network name the users join (1-32 bytes);
 * - `$role`: `room` (a room's network, the only kind the host plans), `guest` (the guest network) or `other` (never
 *   touched);
 * - `$room`: for a room network, the room's number as the school's room list has it (the host matches it); the adapter
 *   knows which network belongs to which room, the host keeps no vendor's naming rule;
 * - `$enabled`, `$windows`, `$onAir`: the observed state; null is unknown or not supported by the source, never off;
 * - `$appliedGeneration`: the generation of the desired state last applied to it and read back (null: none);
 * - `$override`: a local override holding on it (null: none).
 */
final readonly class WifiNetwork
{
    public const ROOM = 'room';
    public const GUEST = 'guest';
    public const OTHER = 'other';

    /** The shape of a network id. */
    public const ID = '/^[\x21-\x7E]{1,64}$/';

    /** @var ?list<array{0:int,1:int}> */
    public ?array $windows;

    /** @param ?array<mixed> $windows the observed weekly on-windows ({@see WeekWindows}), null if the source does not report them */
    public function __construct(
        public string $id,
        public string $name,
        public string $role,
        public string $room = '',
        public ?bool $enabled = null,
        ?array $windows = null,
        public ?bool $onAir = null,
        public ?int $appliedGeneration = null,
        public ?WifiOverride $override = null,
    ) {
        if (preg_match(self::ID, $id) !== 1) {
            throw new InvalidInput('A hálózat azonosítója 1–64 nyomtatható ASCII-karakter.');
        }
        if ($name === '' || strlen($name) > 32 || preg_match('/[\x00-\x1F\x7F]/', $name) === 1 || preg_match('//u', $name) !== 1) {
            throw new InvalidInput('A hálózat neve 1–32 bájt, vezérlőkarakter nélkül.');
        }
        if (!in_array($role, [self::ROOM, self::GUEST, self::OTHER], true)) {
            throw new InvalidInput('A hálózat szerepe room, guest vagy other.');
        }
        if (($role === self::ROOM) !== ($room !== '') || mb_strlen($room) > 20 || $room !== trim($room) || preg_match('/[\x00-\x1F\x7F]/', $room) === 1) {
            throw new InvalidInput('A terem száma (room) csak a terem hálózatán van, és ott kötelező: legfeljebb 20 karakter.');
        }
        if ($appliedGeneration !== null && $appliedGeneration < 1) {
            throw new InvalidInput('Az alkalmazott generáció pozitív egész.');
        }
        $this->windows = $windows === null ? null : WeekWindows::normalise($windows);
    }

    /** @return array<string,mixed> the report's `networks` item (a value not reported is left out) */
    public function data(): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'role' => $this->role]
            + ($this->room === '' ? [] : ['room' => $this->room])
            + array_filter(['enabled' => $this->enabled, 'windows' => $this->windows, 'on_air' => $this->onAir,
                'applied_generation' => $this->appliedGeneration, 'override' => $this->override?->data()], static fn (mixed $v): bool => $v !== null);
    }
}
