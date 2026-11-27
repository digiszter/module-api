<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Http;

use Psr\Http\Message\ResponseInterface;

/**
 * Ends the request with a response from deep inside a handler's call chain (a failed permission check, a missing row):
 * the host catches it and sends its response.
 */
final class EarlyResponse extends \RuntimeException
{
    public function __construct(public readonly ResponseInterface $response)
    {
        parent::__construct('Early response with status '.$response->getStatusCode());
    }
}
