<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Integration;

use Psr\Http\Message\ResponseInterface;

/**
 * An adapter's HTTPS call to its outside system (D-24), the only way out for a package: the host sends it only to an
 * endpoint of the function instance's allowlist in the installation's settings (`adapters.<function>.<instance>.endpoints`),
 * only over https, never to a loopback, link-local or (unless the endpoint is marked as on the school's network) private
 * address, without redirects or a proxy, within the instance's finite timeout; in the restore mode it is held. No
 * arbitrary URL: a refused call throws without sending anything. `$instance` is the one the adapter was built for
 * ({@see BoundInstance}), or the one it names itself.
 *
 * The adapter never holds the binding's secret. A header may carry the host's placeholders instead: `{credential}` (the
 * binding's first secret), and with the binding's `auth` block `{token}` (an access token the host gets in a token
 * exchange signed with that secret, in the issuer's name) or `{token:<account>}` (in an account's name, one the binding
 * names). The host puts them in: the adapter sees neither the secret nor the token.
 */
interface OutboundHttp
{
    /**
     * @param array<string,string> $headers
     * @throws OutboundFailure refused (permanent), not connected (transient), or no answer after sending (uncertain)
     */
    public function send(string $function, string $instance, string $method, string $url, array $headers = [], string $body = ''): ResponseInterface;
}
