<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

/**
 * A table in a letter's body ({@see Letter::$tables}): its header cells, its rows and an optional closing row (a
 * total), every cell plain text (the host escapes it and gives the table the look of its letters).
 */
final readonly class LetterTable
{
    /**
     * @param list<string> $head
     * @param list<list<string>> $rows
     * @param list<string> $foot
     */
    public function __construct(public array $head, public array $rows, public array $foot = [])
    {
        if ($head === []) {
            throw new \InvalidArgumentException('A letter table has a header');
        }
    }
}
