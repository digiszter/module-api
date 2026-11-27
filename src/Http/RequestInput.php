<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Http;

use Psr\Http\Message\ServerRequestInterface;

/**
 * The user's input of a request: on a POST (or any request with a form body) the form's fields, on a GET or HEAD the
 * query string. Every read is typed and never fails: a missing field, or one of the wrong shape (an array where a value
 * is expected, a text where a number is), gives the default. The values are not trimmed or checked: that is the
 * module's work, which throws {@see \SchoolOs\ModuleApi\InvalidInput} with the user's words. The uploaded files come
 * from {@see \SchoolOs\ModuleApi\Files\Uploads}, the route's action from the request attribute {@see Route::ACTION}.
 *
 *   $input = RequestInput::of($request);
 *   $name = $input->text('nev');            // '' if missing
 *   $year = $input->int('ev', 2026);
 *   $members = $input->array('tagok');      // a `tagok[]` field
 */
final readonly class RequestInput
{
    /** @param array<array-key,mixed> $fields */
    public function __construct(private array $fields)
    {
    }

    public static function of(ServerRequestInterface $request): self
    {
        $body = $request->getParsedBody();
        $fields = is_array($body) ? $body : [];
        if ($fields === [] && in_array(strtoupper($request->getMethod()), ['GET', 'HEAD'], true)) {
            $fields = $request->getQueryParams();
        }
        return new self($fields);
    }

    /** Whether the field was sent (with any value, an empty one too). */
    public function has(string $key): bool
    {
        return array_key_exists($key, $this->fields);
    }

    /** A text value; the default if it is missing or not a single value (e.g. an array). */
    public function text(string $key, string $default = ''): string
    {
        $value = $this->fields[$key] ?? null;
        return is_scalar($value) ? (string) $value : $default;
    }

    /** A whole number; the default if it is missing or not a number. */
    public function int(string $key, int $default = 0): int
    {
        $value = $this->fields[$key] ?? null;
        return is_numeric($value) ? (int) $value : $default;
    }

    /**
     * An array field (`tagok[]`); empty if it is missing or a single value.
     *
     * @return array<array-key,mixed>
     */
    public function array(string $key): array
    {
        $value = $this->fields[$key] ?? [];
        return is_array($value) ? $value : [];
    }
}
