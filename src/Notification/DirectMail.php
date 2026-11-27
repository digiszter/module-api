<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Notification;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A kind of letter the module sends to an address without a user account (a parent, an applicant, an outside guest),
 * with the {@see DirectMailer}: its kind (lower-case letters, digits and _, unique within the module; the host names
 * it `<code>/<kind>` in its catalogue of such letters, {@see \SchoolOs\ModuleApi\Manifest::$code}), what it is and who
 * gets it, in the users' words; `$before`: the letter it is listed before in that catalogue (`code/kind`; '': at the
 * end).
 *
 * - `$followsMailSwitch`: it goes to its recipient only while the module's live mail switch is on
 *   ({@see \SchoolOs\ModuleApi\Settings\Field::LIVE_MAIL}); while it is off, to the module's test address
 *   ({@see \SchoolOs\ModuleApi\Settings\Field::TEST_ADDRESS}), and without a test address nowhere. Without it the
 *   letter always goes to its recipient: something the recipient asked for (a login code, a confirmation).
 */
final readonly class DirectMail
{
    public function __construct(
        public string $kind,
        public string $label,
        public string $recipient,
        public bool $followsMailSwitch = true,
        public string $before = '',
    ) {
        if (preg_match('/^[a-z][a-z0-9_]{0,39}$/', $kind) !== 1) {
            throw new InvalidRegistration("A direct mail's kind is lower-case letters, digits and _: $kind");
        }
        if (trim($label) === '' || trim($recipient) === '') {
            throw new InvalidRegistration("The direct mail $kind needs a label and a recipient");
        }
    }
}
