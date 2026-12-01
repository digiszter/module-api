<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Printing;

use SchoolOs\ModuleApi\InvalidInput;

/**
 * One printing account's cumulative counters on one device at one reading ({@see PrintCounterSnapshot}). Printing
 * (black and white, colour) is required; copying and scanning are the source's capabilities
 * ({@see PrintersSource::COPY}, {@see PrintersSource::SCAN}): a value the source does not report is null, and
 * never counts as 0. The unit is the page.
 */
final readonly class PrintCounterReading
{
    /** The largest value of a counter (the stored column is a signed 32-bit integer). */
    public const MAX = 2147483647;

    /**
     * @param string $person the account's id in print accounting (the same person on every device and source)
     * @param string $email the address given for the account on the device ('' if none): only to suggest a pairing
     */
    public function __construct(
        public string $person,
        public string $email,
        public int $printBw,
        public int $printColor,
        public ?int $copyBw = null,
        public ?int $copyColor = null,
        public ?int $scan = null,
    ) {
        if ($person === '' || $person !== trim($person) || mb_strlen($person) > 100 || preg_match('/[\x00-\x1F\x7F]/', $person) === 1) {
            throw new InvalidInput('A fiók azonosítója 1–100 karakter, vezérlőkarakter és szélső szóköz nélkül.');
        }
        if (mb_strlen($email) > 100 || preg_match('/[\x00-\x1F\x7F]/', $email) === 1) {
            throw new InvalidInput('A fiók e-mail-címe legfeljebb 100 karakter.');
        }
        foreach ([$printBw, $printColor, $copyBw, $copyColor, $scan] as $value) {
            if ($value !== null && ($value < 0 || $value > self::MAX)) {
                throw new InvalidInput('Egy számláló 0 és '.self::MAX.' közti egész.');
            }
        }
    }

    /** @return array<string,mixed> the schema's `users` item */
    public function data(): array
    {
        return ['id' => $this->person] + ($this->email === '' ? [] : ['email' => $this->email])
            + ['print' => ['bw' => $this->printBw, 'color' => $this->printColor]]
            + ($this->copyBw === null && $this->copyColor === null ? [] : ['copy' => array_filter(['bw' => $this->copyBw, 'color' => $this->copyColor], static fn (?int $v): bool => $v !== null)])
            + ($this->scan === null ? [] : ['scan' => ['total' => $this->scan]]);
    }
}
