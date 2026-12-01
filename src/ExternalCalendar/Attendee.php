<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\ExternalCalendar;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * A guest of an event (the {@see CalendarProvider::ATTENDEES} capability): an e-mail address (compared without case)
 * and, as read back, the guest's answer (null: not known; the host never writes it).
 */
final readonly class Attendee
{
    public const ACCEPTED = 'accepted';
    public const DECLINED = 'declined';
    public const TENTATIVE = 'tentative';
    public const NEEDS_ACTION = 'needs_action';

    public string $email;

    public function __construct(string $email, public ?string $response = null)
    {
        $email = strtolower(trim($email));
        if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidInput('A meghívott egy e-mail-cím.');
        }
        if ($response !== null && !in_array($response, [self::ACCEPTED, self::DECLINED, self::TENTATIVE, self::NEEDS_ACTION], true)) {
            throw new InvalidInput("A meghívott válasza accepted, declined, tentative vagy needs_action: $response");
        }
        $this->email = $email;
    }
}
