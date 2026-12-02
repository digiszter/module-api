<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Tests;

use PHPUnit\Framework\TestCase;
use SchoolOs\ModuleApi\Integration\Compatibility;
use SchoolOs\ModuleApi\Integration\IntegrationAdapter;
use SchoolOs\ModuleApi\Integration\IntegrationFunction;
use SchoolOs\ModuleApi\InvalidInput;
use SchoolOs\ModuleApi\Tests\Fixture\SampleWebsiteFeed;
use SchoolOs\ModuleApi\Website\Poster;
use SchoolOs\ModuleApi\Website\PosterImage;
use SchoolOs\ModuleApi\Website\PosterList;
use SchoolOs\ModuleApi\Website\WebsiteFeedSource;

/** The port of `core.website_feed` and its value objects, without a host: what an adapter package builds. */
final class WebsiteFeedTest extends TestCase
{
    private const JPEG = "\xFF\xD8\xFF\xE0sample";
    private const PNG = "\x89PNG\r\n\x1A\nsample";

    public function testAnAdapterOfTheCoreFunction(): void
    {
        $function = new IntegrationFunction(WebsiteFeedSource::FUNCTION, WebsiteFeedSource::VERSION, WebsiteFeedSource::class);
        $class = SampleWebsiteFeed::class;
        $this->assertSame([], Compatibility::problems($function, new IntegrationAdapter('sample_site.posters', WebsiteFeedSource::FUNCTION, '1.0', $class)));
        $this->assertNotSame([], Compatibility::problems($function, new IntegrationAdapter('sample_site.posters', WebsiteFeedSource::FUNCTION, '2.0', $class)));
    }

    public function testAListAndItsPosters(): void
    {
        $poster = new Poster('event-17', 'Sample concert', 'https://www.example.org/posters/17.jpg', 'a1b2c3', '', '2026-12-24');
        $list = new PosterList([$poster, new Poster('event-18', '', 'https://www.example.org/posters/18.png', 'ff', '2026-12-01', '2026-12-01')], false);
        $this->assertSame(['event-17', 'event-18'], array_map(static fn (Poster $p): string => $p->key, $list->posters));
        $this->assertFalse($list->complete, 'entries were left out');
        $this->assertTrue((new PosterList([]))->complete, 'an empty complete list: no poster on the website');
        $this->assertSame('image/jpeg', (new PosterImage(self::JPEG, 'image/jpeg'))->type);
        $this->assertSame('image/png', PosterImage::sniff(self::PNG));
        $this->assertSame('', PosterImage::sniff('<html>'));
    }

    public function testInvalidValuesAreRefused(): void
    {
        $poster = new Poster('k', '', 'https://www.example.org/k.jpg', 'f', '', '2026-12-24');
        foreach ([
            'an empty key' => static fn (): object => new Poster('', '', 'https://www.example.org/k.jpg', 'f', '', '2026-12-24'),
            'a key with a space' => static fn (): object => new Poster('a b', '', 'https://www.example.org/k.jpg', 'f', '', '2026-12-24'),
            'a long key' => static fn (): object => new Poster(str_repeat('k', 121), '', 'https://www.example.org/k.jpg', 'f', '', '2026-12-24'),
            'a title on two lines' => static fn (): object => new Poster('k', "a\nb", 'https://www.example.org/k.jpg', 'f', '', '2026-12-24'),
            'a long title' => static fn (): object => new Poster('k', str_repeat('t', 201), 'https://www.example.org/k.jpg', 'f', '', '2026-12-24'),
            'no image' => static fn (): object => new Poster('k', '', '', 'f', '', '2026-12-24'),
            'an image with a space' => static fn (): object => new Poster('k', '', 'https://www.example.org/a b.jpg', 'f', '', '2026-12-24'),
            'no fingerprint' => static fn (): object => new Poster('k', '', 'https://www.example.org/k.jpg', '', '', '2026-12-24'),
            'a long fingerprint' => static fn (): object => new Poster('k', '', 'https://www.example.org/k.jpg', str_repeat('f', 33), '', '2026-12-24'),
            'no last day' => static fn (): object => new Poster('k', '', 'https://www.example.org/k.jpg', 'f', '', ''),
            'a day that does not exist' => static fn (): object => new Poster('k', '', 'https://www.example.org/k.jpg', 'f', '', '2026-02-31'),
            'a day with a time' => static fn (): object => new Poster('k', '', 'https://www.example.org/k.jpg', 'f', '2026-12-01T08:00', '2026-12-24'),
            'the first day after the last' => static fn (): object => new Poster('k', '', 'https://www.example.org/k.jpg', 'f', '2026-12-25', '2026-12-24'),
            'a poster twice' => static fn (): object => new PosterList([$poster, $poster]),
            'not a poster' => static fn (): object => new PosterList([['key' => 'k']]),
            'too many posters' => static fn (): object => new PosterList(array_map(static fn (int $i): Poster
                => new Poster("k$i", '', 'https://www.example.org/k.jpg', 'f', '', '2026-12-24'), range(1, PosterList::MAX_POSTERS + 1))),
            'an empty image' => static fn (): object => new PosterImage('', 'image/jpeg'),
            'a type not allowed' => static fn (): object => new PosterImage('GIF89a', 'image/gif'),
            'a page given as an image' => static fn (): object => new PosterImage('<html>', 'image/jpeg'),
            'a PNG declared as a JPEG' => static fn (): object => new PosterImage(self::PNG, 'image/jpeg'),
            'a too large image' => static fn (): object => new PosterImage(self::JPEG.str_repeat('x', PosterImage::MAX_BYTES), 'image/jpeg'),
        ] as $case => $make) {
            try {
                $make();
                $this->fail("$case: no refusal");
            } catch (InvalidInput) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
