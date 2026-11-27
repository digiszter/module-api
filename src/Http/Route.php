<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Http;

use Psr\Http\Server\RequestHandlerInterface;
use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A route of the staff application: a method, a path pattern (FastRoute syntax: `/notes/{id:\d+}`; the placeholders
 * arrive as request attributes) and the module's PSR-15 request handler. Every route needs a logged-in user: without a
 * session the host starts the login. {@see screen()} names the menu screen the route belongs to: it then needs the
 * screen's read right (`<screen>_o`), and a page it renders ({@see Page}) is framed under that screen's main module.
 * Without a screen (a route of a role's screen, {@see \SchoolOs\ModuleApi\Auth\Role}: the handler checks who may), its
 * pages are framed under the module's first main module; the address of a screen placed in the host's menu
 * (`/<key>`, {@see \SchoolOs\ModuleApi\Menu\PlacedScreen}) under the host's main module it is placed in. {@see requires()} adds an action right. The host checks the
 * rights before the handler runs (a page request gets the framed "no permission" page, a fragment or API request a
 * plain 403).
 *
 * One handler may serve several routes: {@see action()} names the route for its handler, which gets the name as the
 * request attribute {@see ACTION}.
 */
final readonly class Route
{
    /** The request attribute that carries the route's {@see action()} name. */
    public const ACTION = '_route_action';

    private const METHODS = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

    /**
     * @param class-string<RequestHandlerInterface> $handler
     * @param list<string> $rights
     */
    private function __construct(
        public string $method,
        public string $path,
        public string $handler,
        public ?string $screen = null,
        public array $rights = [],
        public string $action = '',
    ) {
        if (!in_array($method, self::METHODS, true)) {
            throw new InvalidRegistration("Not a route method: $method");
        }
        if (preg_match('#^/[A-Za-z0-9_\-/{}:\\\\+*.\[\]]*$#', $path) !== 1) {
            throw new InvalidRegistration("A route path starts with / (FastRoute pattern): $path");
        }
        foreach ([...($screen === null ? [] : [$screen]), ...$rights] as $key) {
            if (preg_match('/^[a-z][a-z0-9_]{1,63}$/', $key) !== 1) {
                throw new InvalidRegistration("A screen or right key is lower-case letters, digits and _: $key");
            }
        }
        if ($action !== '' && (preg_match('/^[a-z][A-Za-z0-9]{0,63}$/', $action) !== 1 || $action === 'handle')) {
            throw new InvalidRegistration("A route action is a name of letters and digits (not handle): $action");
        }
    }

    /** @param class-string<RequestHandlerInterface> $handler */
    public static function get(string $path, string $handler): self
    {
        return new self('GET', $path, $handler);
    }

    /** @param class-string<RequestHandlerInterface> $handler */
    public static function post(string $path, string $handler): self
    {
        return new self('POST', $path, $handler);
    }

    /** @param class-string<RequestHandlerInterface> $handler */
    public static function put(string $path, string $handler): self
    {
        return new self('PUT', $path, $handler);
    }

    /** @param class-string<RequestHandlerInterface> $handler */
    public static function delete(string $path, string $handler): self
    {
        return new self('DELETE', $path, $handler);
    }

    /** The menu screen the route belongs to (its read right is needed, its page is framed under its main module). */
    public function screen(string $screen): self
    {
        return new self($this->method, $this->path, $this->handler, $screen, $this->rights, $this->action);
    }

    /** An action right the route needs besides the screen's. */
    public function requires(string $right): self
    {
        return new self($this->method, $this->path, $this->handler, $this->screen, [...$this->rights, $right], $this->action);
    }

    /** The route's name for its handler (the request attribute {@see ACTION}); unique among the handler's routes. */
    public function action(string $action): self
    {
        return new self($this->method, $this->path, $this->handler, $this->screen, $this->rights, $action);
    }

    /**
     * Every right the route needs: the screen's read right first.
     *
     * @return list<string>
     */
    public function neededRights(): array
    {
        return [...($this->screen === null ? [] : [$this->screen.'_o']), ...$this->rights];
    }
}
