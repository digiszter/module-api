<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Website;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * A poster's image as the website gave it (`core.website_feed` 1.0): its bytes and its media type, one of {@see TYPES},
 * checked against the bytes' own signature (a declared type is not trusted), at most {@see MAX_BYTES}. The host processes
 * it like an uploaded image (its size and ratio are the host's rules).
 */
final readonly class PosterImage
{
    /**
     * The largest image accepted: the host's limit of a `core.website_feed` binding's outbound answer (its `max_bytes` is
     * at most 8 MiB, and may be smaller; a poster is a full portrait picture), so the website gives its posters at most
     * this size.
     */
    public const MAX_BYTES = 8_388_608;

    /** The media types accepted, with their signatures. */
    public const TYPES = ['image/jpeg', 'image/png'];

    public function __construct(public string $bytes, public string $type)
    {
        if ($bytes === '') {
            throw new InvalidInput('Üres a plakát képe.');
        }
        if (strlen($bytes) > self::MAX_BYTES) {
            throw new InvalidInput('A plakát képe nagyobb a megengedettnél.');
        }
        if (!in_array($type, self::TYPES, true)) {
            throw new InvalidInput('A plakát képe csak JPEG vagy PNG lehet.');
        }
        if (self::sniff($bytes) !== $type) {
            throw new InvalidInput('A plakát képének tartalma nem a megadott típusú.');
        }
    }

    /** The bytes' media type by their signature, or '' for none of {@see TYPES}. */
    public static function sniff(string $bytes): string
    {
        return match (true) {
            str_starts_with($bytes, "\xFF\xD8\xFF") => 'image/jpeg',
            str_starts_with($bytes, "\x89PNG\r\n\x1A\n") => 'image/png',
            default => '',
        };
    }
}
