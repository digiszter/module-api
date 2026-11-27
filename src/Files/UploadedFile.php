<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Files;

/**
 * A file of the request ({@see Uploads}): its name as the user's computer gave it (no path), its temporary path (move it
 * away with `move_uploaded_file()` to keep it), its size in bytes and its extension in lower case.
 */
final readonly class UploadedFile
{
    public function __construct(public string $name, public string $path, public int $size, public string $extension)
    {
    }
}
