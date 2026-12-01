<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

use Psr\Http\Message\ResponseInterface;

/**
 * An adapter's HTTPS call to its outside system (D-24), the only way out for a package: the host sends it only to an
 * endpoint of the function instance's allowlist in the installation's settings (`adapters.<function>.<instance>.endpoints`),
 * only over https, never to a loopback, link-local or (unless the endpoint is marked as on the school's network) private
 * address, without redirects or a proxy, within the instance's finite timeout; in the restore mode it is held. No
 * arbitrary URL: a refused call throws without sending anything.
 */
interface OutboundHttp
{
    /**
     * @param array<string,string> $headers
     * @throws OutboundFailure refused (permanent), not connected (transient), or no answer after sending (uncertain)
     */
    public function send(string $function, string $instance, string $method, string $url, array $headers = [], string $body = ''): ResponseInterface;
}
