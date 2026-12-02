<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests\Fixture;

use SchoolOs\ModuleApi\InvalidInput;
use SchoolOs\ModuleApi\Website\Poster;
use SchoolOs\ModuleApi\Website\PosterImage;
use SchoolOs\ModuleApi\Website\PosterList;
use SchoolOs\ModuleApi\Website\WebsiteFeedSource;

/** A vendor's in-process adapter of `core.website_feed` (the tests' sample). */
final class SampleWebsiteFeed implements WebsiteFeedSource
{
    public function posters(): PosterList
    {
        return new PosterList([]);
    }

    public function image(Poster $poster): PosterImage
    {
        throw new InvalidInput('No such poster.');
    }
}
