<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Wifi;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * A network's weekly on-windows: `[from, to)` pairs in minutes from Monday 00:00 in the school's time zone (0 … 10080),
 * the same every week. `[]` is off all week, `[[0, 10080]]` on all the time. Normalised: sorted, the overlapping and
 * touching windows merged.
 */
final class WeekWindows
{
    /** The minutes of a week. */
    public const WEEK = 7 * 1440;

    /** At most this many windows (a window a day for each lesson of a full week, with room to spare). */
    public const MAX = 200;

    /**
     * @param array<mixed> $windows a list of `[from, to]` integer pairs
     * @return list<array{0:int,1:int}>
     */
    public static function normalise(array $windows): array
    {
        if (!array_is_list($windows) || count($windows) > self::MAX) {
            throw new InvalidInput('Az időablakok listája legfeljebb '.self::MAX.' [kezdet, vég] párból áll.');
        }
        $pairs = [];
        foreach ($windows as $window) {
            if (!is_array($window) || !array_is_list($window) || count($window) !== 2 || !is_int($window[0]) || !is_int($window[1])
                || $window[0] < 0 || $window[1] > self::WEEK || $window[0] >= $window[1]) {
                throw new InvalidInput('Egy időablak [kezdet, vég] a hét perceiben (0 ≤ kezdet < vég ≤ '.self::WEEK.').');
            }
            $pairs[] = [$window[0], $window[1]];
        }
        usort($pairs, static fn (array $a, array $b): int => $a <=> $b);
        $merged = [];
        foreach ($pairs as [$from, $to]) {
            $last = count($merged) - 1;
            if ($last >= 0 && $from <= $merged[$last][1]) {
                $merged[$last][1] = max($merged[$last][1], $to);
                continue;
            }
            $merged[] = [$from, $to];
        }
        return $merged;
    }
}
