<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Website;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * One poster of the website (`core.website_feed` 1.0): an event's ready image for the displays.
 *
 * - `$key`: the poster's stable id at the website (the same event keeps it; 1-120 printable ASCII characters);
 * - `$title`: its name for the people who arrange the displays (at most 200 characters, one line; '' if the website
 *   gives none: the host names it by its key);
 * - `$image`: where the provider fetches its image from (its own reference, given back in {@see WebsiteFeedSource::image()};
 *   the host never fetches it itself);
 * - `$fingerprint`: the version of its image (1-32 printable ASCII characters, e.g. a hash of the image): a new one means
 *   a new image;
 * - `$from`: its first day (`Y-m-d`), '' when the website gives none;
 * - `$until`: its last day (`Y-m-d`): after it the poster is taken down.
 * The days are the website's calendar days, without a time zone.
 */
final readonly class Poster
{
    /** The shape of a key (the host stores at most 120 characters). */
    public const KEY = '/^[\x21-\x7E]{1,120}$/';

    /** The shape of a fingerprint (the host stores at most 32 characters). */
    public const FINGERPRINT = '/^[\x21-\x7E]{1,32}$/';

    public function __construct(
        public string $key,
        public string $title,
        public string $image,
        public string $fingerprint,
        public string $from,
        public string $until,
    ) {
        if (preg_match(self::KEY, $key) !== 1) {
            throw new InvalidInput('A plakát kulcsa 1–120 látható ASCII-karakter.');
        }
        if (mb_strlen($title) > 200 || preg_match('/[\x00-\x1F\x7F]/', $title) === 1) {
            throw new InvalidInput('A plakát címe legfeljebb 200 karakter, egy sorban.');
        }
        if ($image === '' || strlen($image) > 2000 || preg_match('/[\x00-\x20\x7F]/', $image) === 1) {
            throw new InvalidInput('A plakát képének címe hiányzik vagy hibás.');
        }
        if (preg_match(self::FINGERPRINT, $fingerprint) !== 1) {
            throw new InvalidInput('A plakát lenyomata 1–32 látható ASCII-karakter.');
        }
        if (!self::day($until) || ($from !== '' && !self::day($from))) {
            throw new InvalidInput('A plakát napjai létező dátumok (ÉÉÉÉ-HH-NN), az utolsó nap kötelező.');
        }
        if ($from !== '' && $from > $until) {
            throw new InvalidInput('A plakát első napja nem lehet az utolsó után.');
        }
    }

    private static function day(string $value): bool
    {
        $day = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        return $day !== false && $day->format('Y-m-d') === $value;
    }
}
