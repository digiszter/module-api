<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Website;

/**
 * The port of the core function `core.website_feed` (D-24, #1943): what the school's own website publishes for the
 * school's other surfaces to show, read-only and vendor-neutral. In 1.0 that is the website's ready posters of its events
 * (a list with each poster's validity, and the poster's image), which the displays show. The host owns what happens with
 * them (which display sequence, what a dismissed poster is, when one goes down); the provider only reads the website and
 * translates its format. In-process only: a module's adapter (`Registrar::integrationAdapter()` with this function's id
 * and version), bound by the installation (`adapters.core.website_feed.default`), its calls only through
 * {@see \SchoolOs\ModuleApi\Integration\OutboundHttp} (the binding's https allowlist, timeout and size limit, no
 * redirects). Every module may ask for it (`Adapters::adapter()`): its data is public. The rules: docs/sos/WEBSITE-FEED.md.
 *
 * The provider's duties:
 * - a poster keeps its key ({@see Poster::$key}) as long as it is the same event's poster, and its fingerprint changes
 *   when, and only when, its image does: the host downloads an image only for a new key or a new fingerprint;
 * - an entry of the website's list it cannot read (a missing key, image, fingerprint or last day, a value of a wrong
 *   shape) is left out, and then the list is not complete ({@see PosterList::$complete}): the host takes nothing down
 *   because of a missing key, only what expired;
 * - a list it cannot read at all (no answer, an error status, not the expected document) is an
 *   {@see \SchoolOs\ModuleApi\Integration\OutboundFailure}, never an empty list: the host changes nothing;
 * - an image is the bytes as the website gave them, of one of {@see PosterImage::TYPES}; one it cannot fetch is an
 *   `OutboundFailure`, one of another type an {@see \SchoolOs\ModuleApi\InvalidInput}: that one poster stays as it is.
 */
interface WebsiteFeedSource
{
    /** The function's id. */
    public const FUNCTION = 'core.website_feed';

    /** The contract's version: what can break an adapter is a new major. */
    public const VERSION = '1.0';

    /**
     * The website's current posters, in its own order.
     *
     * @throws \SchoolOs\ModuleApi\Integration\OutboundFailure the list could not be read
     */
    public function posters(): PosterList;

    /**
     * The image of a poster of the list just read.
     *
     * @throws \SchoolOs\ModuleApi\Integration\OutboundFailure it could not be fetched
     * @throws \SchoolOs\ModuleApi\InvalidInput it is no image of an allowed type
     */
    public function image(Poster $poster): PosterImage;
}
