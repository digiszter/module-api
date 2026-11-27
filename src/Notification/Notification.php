<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A staff notification the module offers: its code (the notification group, lower-case letters, digits and _, unique in
 * the installation; start it with the module's name), its event within the code, the label in the users' notification
 * settings and one sentence on when it comes, in the user's own eyes. The users switch it on or off in their settings,
 * by channel (the host's default for a switchable notification: in the application on, by e-mail off); the host lists
 * it while the module is switched on. The module sends it with the {@see StaffNotifier}.
 *
 * - `$mandatory`: the users cannot switch it off; without a setting of their own it comes by e-mail.
 * - `$role`: only the users a role of the module holds for see it in their settings (a role key, {@see
 *   \SchoolOs\ModuleApi\Auth\Role}); without it, every staff member.
 * - `$link`: the path of the module's screen the settings link to.
 * - `$teachersOnly`: only the teachers see it in their settings (a staff member of the teacher registry).
 * - `$before`: the notification it is listed before in the users' settings (`code/event` of the host's list; '': at the
 *   end).
 * - `$followsMailSwitch`: it is delivered only while the module's live mail switch is on
 *   ({@see \SchoolOs\ModuleApi\Settings\Field::LIVE_MAIL}); while it is off, every letter goes to the module's test
 *   address ({@see \SchoolOs\ModuleApi\Settings\Field::TEST_ADDRESS}) instead, and nothing into the application.
 * - `$addressSetting`: it goes to one address, the value of the module's editable setting of this key (an e-mail
 *   field, {@see \SchoolOs\ModuleApi\Settings\Field::email()}), sent with {@see StaffNotifier::notifyAddressee()}:
 *   only the owner of that address sees it in the settings (an account's, by its channels; another address gets a
 *   letter). Nothing goes while the setting is empty.
 */
final readonly class Notification
{
    public function __construct(
        public string $code,
        public string $event,
        public string $label,
        public string $description,
        public bool $mandatory = false,
        public ?string $role = null,
        public string $link = '',
        public bool $followsMailSwitch = false,
        public bool $teachersOnly = false,
        public string $before = '',
        public string $addressSetting = '',
    ) {
        foreach (['code' => $code, 'event' => $event] as $what => $name) {
            if (preg_match('/^[a-z][a-z0-9_]{0,39}$/', $name) !== 1) {
                throw new InvalidRegistration("A notification's $what is lower-case letters, digits and _: $name");
            }
        }
        if (trim($label) === '' || trim($description) === '') {
            throw new InvalidRegistration("The notification $code/$event needs a label and a description");
        }
        if ($role !== null && preg_match('/^[a-z][a-z0-9_]{1,63}$/', $role) !== 1) {
            throw new InvalidRegistration("The notification $code/$event names no role key: $role");
        }
        if ($addressSetting !== '' && preg_match('/^[a-z][a-z0-9_]{0,59}$/', $addressSetting) !== 1) {
            throw new InvalidRegistration("The notification $code/$event names no setting key: $addressSetting");
        }
        if ($addressSetting !== '' && ($role !== null || $teachersOnly)) {
            throw new InvalidRegistration("The notification $code/$event goes to the address of a setting: it names no role or teachers");
        }
        if ($link !== '' && preg_match('#^/[A-Za-z0-9_\-/]*(\?[A-Za-z0-9_\-=&]+)?$#', $link) !== 1) {
            throw new InvalidRegistration("The notification $code/$event links to a path (/…, with a query at most): $link");
        }
    }
}
