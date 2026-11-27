<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Kiosk;

/**
 * The usage statistics of a kiosk's pages (port; a kiosk request only): the host records the calls of its JSON API by
 * itself, a kiosk of server-rendered pages and posted forms records what its visitors did here, under the kiosk's usage
 * key ({@see Kiosk::$usage}). The subject is kept only as a pseudonym.
 */
interface KioskActivity
{
    /** A page shown. */
    public const OPEN = 'megnyitas';
    /** A login, or a try. */
    public const LOGIN = 'belepes';
    /** A login code asked ({@see CodeLogin::request()}): a code held back counts as failed, without telling the visitor. */
    public const CODE = 'kodkeres';
    /** Something the visitor did. */
    public const ACTION = 'muvelet';
    /** A request that failed (an unknown page, an expired form). */
    public const ERROR = 'hiba';

    /**
     * One event: the page or the action (`belepes`, `jelentkezes/lemondas`), its kind ({@see OPEN} …), whether it
     * succeeded and why not (a failed one), and who is logged in after it (null: nobody).
     */
    public function record(string $page, string $event, bool $success = true, string $message = '', ?string $subject = null): void;
}
