<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi;

/**
 * The user's input is wrong: the message says what, in the user's words. A request handler may let it escape: the host
 * answers 422 with the message as an error toast.
 */
final class InvalidInput extends \DomainException
{
}
