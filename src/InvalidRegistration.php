<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi;

/** A manifest or registration that breaks this API's rules: the host stops at startup with its message. */
final class InvalidRegistration extends \InvalidArgumentException
{
}
