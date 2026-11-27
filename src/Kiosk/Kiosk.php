<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

use SchoolOs\ModuleApi\Http\Route;
use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A kiosk of the module: a small public site of its own host name for people without a staff account (an invited
 * speaker, a parent, a visitor), served by the host's common kiosk entry point. The module brings only its routes and its
 * static files; the web server's site of the kiosk names it by {@see $app} (`DIGISZTER_KIOSK`), so a module never puts a
 * PHP file into a web root. While the module is switched off the kiosk answers 404.
 *
 * - {@see $app}: its name in the logs and in the web server's settings (`szin-kiosk`).
 * - {@see $routes}: its pages and its JSON API, each a {@see Route} with a PSR-15 handler; a kiosk route needs no login
 *   and names no screen or right (the handler checks its own visitor, {@see CodeLogin}). Its address is the route's path
 *   on the kiosk's host (`/` for its page). Every route under `/api/` is a call of its API: the host records it in the
 *   usage statistics of {@see $usage} (its action is the path's first part after `/api/`, labelled in {@see $actions}).
 * - {@see $host}: the key of its host name in the settings (`school.hosts.<host>`), required while the module is on;
 *   empty: it has none of its own.
 * - {@see $mailSender}: its own sender of the settings (`integrations.smtp.senders.<sender>`), for the letters it sends
 *   while answering ({@see \SchoolOs\ModuleApi\Notification\DirectMailer::send()}); empty: the installation's.
 * - {@see $session}: the name of its visitors' session cookie.
 * - {@see $usage}: its key in the portal usage statistics and the scope of its {@see CodeLogin}; with {@see $title} (the
 *   statistics' name of it), {@see $userNoun} (what its user is called), {@see $users} (who may log in, by name: a
 *   {@see KioskUsers} class, with {@see $usersGroup} and {@see $usersNote}) and {@see $before} (its place among the
 *   statistics' surfaces). Empty: an unattended display nobody operates (its opening counts the screens, not a use), it
 *   is not in the statistics, has no API and no {@see CodeLogin}.
 * - {@see $logBefore}: its place among the log sources (an app's name).
 * - {@see $parents}: its users are parents of the school's parent registry (its {@see CodeLogin}'s subject is the
 *   parent's id, {@see \SchoolOs\ModuleApi\Directory\Guardian::$id}); the statistics list them by name, those of
 *   children in {@see $grades} (every grade: `[]`).
 * - {@see $anonymous}: its users have no account and are never named (outside guests, other schools' pupils): the
 *   statistics show only their number, followed by {@see $countNote} (`' (különböző e-mail-cím)'`), with
 *   {@see $usersNote} after it. With {@see $possibleUsers} (a {@see KioskUserIds} class) it also counts who could have
 *   logged in ({@see $usersGroup}, with {@see $usersNote} as its sentence).
 */
final readonly class Kiosk
{
    /** The path prefix of the kiosk's JSON API. */
    public const API = '/api/';

    /** @var list<Route> */
    public array $routes;

    /**
     * @param list<Route> $routes
     * @param array<string,string> $actions the API's actions (the path's first part after `/api/`) → their labels
     * @param ?class-string<KioskUsers> $users
     * @param list<int> $grades with {@see $parents}: the grades of their children
     * @param ?class-string<KioskUserIds> $possibleUsers
     */
    public function __construct(
        public string $app,
        public string $title,
        array $routes,
        public string $usage,
        public string $session,
        public string $host = '',
        public string $mailSender = '',
        public string $userNoun = '',
        public array $actions = [],
        public ?string $users = null,
        public string $usersGroup = '',
        public string $usersNote = '',
        public string $before = '',
        public string $logBefore = '',
        public bool $parents = false,
        public array $grades = [],
        public bool $anonymous = false,
        public string $countNote = '',
        public ?string $possibleUsers = null,
    ) {
        foreach ($grades as $grade) {
            if (!in_array($grade, range(1, 13), true)) {
                throw new InvalidRegistration("The kiosk $app's grades are school grades (1-13)");
            }
        }
        if ($usage === '' && ($parents || $grades !== [])) {
            throw new InvalidRegistration("The kiosk $app names its users without a usage key");
        }
        if (preg_match('/^[a-z][a-z0-9]*(-[a-z0-9]+)*$/', $app) !== 1 || strlen($app) > 40) {
            throw new InvalidRegistration("A kiosk's name is lower-case letters, digits and -: $app");
        }
        if (trim($title) === '') {
            throw new InvalidRegistration("The kiosk $app has no title");
        }
        if ($usage !== '' && preg_match('/^[a-z][a-z0-9]{1,19}$/', $usage) !== 1) {
            throw new InvalidRegistration("The kiosk $app's usage key is 2-20 lower-case letters and digits: $usage");
        }
        if (preg_match('/^[a-z][a-z0-9_]{1,39}$/', $session) !== 1) {
            throw new InvalidRegistration("The kiosk $app's session name is lower-case letters, digits and _: $session");
        }
        foreach (['host' => $host, 'mail sender' => $mailSender] as $what => $key) {
            if ($key !== '' && preg_match('/^[a-z][a-z0-9_]{1,63}$/', $key) !== 1) {
                throw new InvalidRegistration("The kiosk $app's $what is lower-case letters, digits and _: $key");
            }
        }
        if ($routes === []) {
            throw new InvalidRegistration("The kiosk $app has no route");
        }
        $seen = [];
        foreach ($routes as $route) {
            if ($route->screen !== null || $route->rights !== []) {
                throw new InvalidRegistration("A kiosk route needs no screen or right: {$route->method} {$route->path} of $app");
            }
            $key = $route->method.' '.$route->path;
            if (isset($seen[$key])) {
                throw new InvalidRegistration("The kiosk $app has the route $key twice");
            }
            $seen[$key] = true;
            if ($usage === '' && str_starts_with($route->path, self::API)) {
                throw new InvalidRegistration("The kiosk $app has an API without a usage key: $key");
            }
        }
        if ($usage === '' && ($users !== null || $actions !== [])) {
            throw new InvalidRegistration("The kiosk $app names its users or actions without a usage key");
        }
        foreach ($actions as $action => $label) {
            if (preg_match('/^[a-z][a-z0-9-]*$/', $action) !== 1 || trim($label) === '') {
                throw new InvalidRegistration("A kiosk action is a path part with a label: $action of $app");
            }
        }
        if ($anonymous && ($usage === '' || $users !== null || $parents)) {
            throw new InvalidRegistration("The kiosk $app counts its users without names: it needs a usage key, and names none");
        }
        if (!$anonymous && ($possibleUsers !== null || $countNote !== '')) {
            throw new InvalidRegistration("The kiosk $app counts its possible users only when they are anonymous");
        }
        if (($users !== null || $possibleUsers !== null) && trim($usersGroup) === '') {
            throw new InvalidRegistration("The kiosk $app lists its users without a group name");
        }
        $this->routes = $routes;
    }
}
