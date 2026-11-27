<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\School;

/** The installation's institution (port): its names, its time zone, its apps' addresses and its images. */
interface Institution
{
    /** The full name. */
    public function name(): string;

    /** The short name (for headings, file names). */
    public function shortName(): string;

    /** The school's public website (`https://…`, without a trailing slash); empty when the installation has none. */
    public function website(): string;

    /** The time zone of the school's days and times. */
    public function timeZone(): \DateTimeZone;

    /**
     * The absolute URL of a path of the staff application (for letters: `/notes/12` → `https://…/notes/12`); empty when
     * the installation has no address set.
     */
    public function url(string $path): string;

    /**
     * The absolute URL of a path of another app of the installation, by the app's key among the school's host names
     * (`student_portal`, a kiosk's key); empty when the installation has no address set for it.
     */
    public function appUrl(string $app, string $path = ''): string;

    /**
     * The school's logo for a page's `<img>` (a kiosk's page): the school's own image, or the host's default one under
     * the web root's `/assets/`.
     */
    public function logoUrl(): string;

    /** The school's icon for a page's browser tab (`<link rel="icon">`): its own, or the logo. */
    public function tabIconUrl(): string;

    /** The school office's e-mail address (where outsiders may write, e.g. to cancel); empty when none is set. */
    public function officeEmail(): string;
}
