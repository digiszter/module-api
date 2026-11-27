<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Settings;

use SchoolOs\ModuleApi\InvalidRegistration;

/**
 * A switch the module's officers can time ({@see \SchoolOs\ModuleApi\Registrar::timedSwitch()}): a {@see Field::toggle()}
 * with a day ({@see Field::date()}) and a time ({@see Field::time()}) of its automatic opening (switching on) and of its
 * automatic closing (switching off), all of one group. Either pair may be missing (a deadline only: the switch is opened by
 * hand). The switch is the current state: when a time comes, the host's job switches it and clears the time; the module
 * reads it through {@see TimedSwitches}. With `$onMeansClosed` the switch on is the closed state („… lezárva”).
 */
final readonly class TimedSwitch
{
    public function __construct(
        public string $switch,
        public ?string $openDate = null,
        public ?string $openTime = null,
        public ?string $closeDate = null,
        public ?string $closeTime = null,
        public bool $onMeansClosed = false,
    ) {
        if (($openDate === null) !== ($openTime === null) || ($closeDate === null) !== ($closeTime === null)) {
            throw new InvalidRegistration("The timed switch $switch needs a day and a time for each of its times");
        }
        if ($openDate === null && $closeDate === null) {
            throw new InvalidRegistration("The timed switch $switch has no time");
        }
    }

    /** @return list<string> its fields' keys */
    public function keys(): array
    {
        return array_values(array_filter([$this->switch, $this->openDate, $this->openTime, $this->closeDate, $this->closeTime],
            static fn (?string $key): bool => $key !== null));
    }
}
