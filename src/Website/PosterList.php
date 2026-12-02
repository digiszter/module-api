<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Website;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * The website's posters at one moment (`core.website_feed` 1.0). A complete list names every current poster (one left
 * out is no longer on the website); a list that is not complete left out entries the provider could not read, so a poster
 * missing from it may still be there: the host takes down only what expired.
 */
final readonly class PosterList
{
    /** A list holds at most this many posters. */
    public const MAX_POSTERS = 500;

    /** @var list<Poster> */
    public array $posters;

    /** @param array<mixed> $posters a list of {@see Poster}, each key once */
    public function __construct(array $posters, public bool $complete = true)
    {
        if (count($posters) > self::MAX_POSTERS) {
            throw new InvalidInput('Egy lista legfeljebb '.self::MAX_POSTERS.' plakátot tartalmazhat.');
        }
        $list = [];
        foreach ($posters as $poster) {
            if (!$poster instanceof Poster) {
                throw new InvalidInput('A lista elemei Poster-ek.');
            }
            if (isset($list[$poster->key])) {
                throw new InvalidInput('Egy plakát kulcsa kétszer szerepel a listában.');
            }
            $list[$poster->key] = $poster;
        }
        $this->posters = array_values($list);
    }
}
