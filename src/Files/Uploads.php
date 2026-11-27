<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Files;

/**
 * The files uploaded with the current request (port), checked by the application's common rules: the server's limits,
 * the module's limit and extensions, an error message in the user's words for each.
 */
interface Uploads
{
    /**
     * The files of a multi-file field (`<input type="file" name="files[]" multiple>`); an empty field is an empty list.
     *
     * @param string $what the thing in the messages ("fájlt", "képfájlt")
     * @param list<string> $extensions the accepted extensions in lower case (empty: any)
     * @return list<UploadedFile>
     * @throws \SchoolOs\ModuleApi\InvalidInput a file breaks a rule, or there are more than `$maxCount`
     */
    public function files(string $field, string $what, int $maxBytes, array $extensions = [], int $maxCount = 10): array;

    /** The request came empty because it was over the server's size limit (no field and no file arrived). */
    public function tooLarge(): bool;
}
