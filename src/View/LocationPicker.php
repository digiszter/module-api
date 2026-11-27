<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\View;

/**
 * The host's place picker of an item ({@see View::locationPicker()}), as the school's events have it: the kind of the
 * place in a band (none, a school room, a room asked of the room officers, elsewhere), under it the school's rooms by
 * floor (the bookable ones and the approval ones marked) or the text of „elsewhere”. The fields it posts: `teremid`,
 * the kind (`helyszin_mod`) and the text (`$textName`).
 *
 * `$modes`: the kinds one may choose (in the host's order); `$labels`: the module's own labels of kinds; `$requests`:
 * whether a room may be asked for; `$legend` = '': the caller's heading is the label; `$disabled`: read only.
 */
final readonly class LocationPicker
{
    public const NONE = '';
    public const ROOM = 'terem';
    public const REQUEST = 'keres';
    public const ELSEWHERE = 'mashol';

    /**
     * @param list<string> $modes
     * @param array<string,string> $labels kind → label
     */
    public function __construct(
        public string $id,
        public ?int $roomId,
        public string $mode,
        public string $text = '',
        public array $modes = [self::NONE, self::ROOM, self::REQUEST, self::ELSEWHERE],
        public array $labels = [],
        public bool $requests = true,
        public string $textName = 'helyszin',
        public int $textMax = 60,
        public string $placeholder = 'pl. Nagytemplom, Eger',
        public string $legend = 'Helyszín',
        public bool $disabled = false,
    ) {
    }
}
