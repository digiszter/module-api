<?php

declare(strict_types=1);

namespace SchoolOs\ModuleApi\Printing;

use DateTimeImmutable;
use SchoolOs\ModuleApi\InvalidInput;

/**
 * One reading of one device (`core.printers` 1.0): its accounts' cumulative counters at the moment of capture.
 *
 * - `$id`: the reading's stable id at the source (the same reading sent again keeps it; 1-128 printable ASCII
 *   characters, {@see \SchoolOs\ModuleApi\Integration\ExternalId::VALUE});
 * - `$device`: the device's stable id at the source (serial number, own name or address; it need not be an IP);
 * - `$capturedAt`: the time of the reading; it decides which reading is the newer one;
 * - `$full`: a full snapshot lists every account of the device (one left out is no longer on it), a partial one only
 *   the listed accounts (the others keep their readings);
 * - `$day`: the school day the reading belongs to; null is the day of `$capturedAt` in the school's time zone, an earlier
 *   day is for loading an older export (never a later one, the host refuses that).
 */
final readonly class PrintCounterSnapshot
{
    /** The shape of a device id (the stored column is 40 characters). */
    public const DEVICE = '/^[0-9A-Za-z._:-]{1,40}$/';

    /** The only unit in 1.0: pages (printed, copied or scanned pages). */
    public const UNIT = 'pages';

    /** A snapshot holds at most this many accounts. */
    public const MAX_USERS = 1000;

    /** @var list<PrintCounterReading> */
    public array $readings;

    /** @param array<mixed> $readings the accounts' readings, a list of {@see PrintCounterReading} */
    public function __construct(
        public string $id,
        public string $device,
        public string $model,
        public DateTimeImmutable $capturedAt,
        public bool $full,
        array $readings,
        public ?DateTimeImmutable $day = null,
    ) {
        if (preg_match(self::DEVICE, $device) !== 1) {
            throw new InvalidInput('A gép azonosítója 1–40 karakter: betű, szám, pont, kettőspont, aláhúzás, kötőjel.');
        }
        if (mb_strlen($model) > 60 || preg_match('/[\x00-\x1F\x7F]/', $model) === 1) {
            throw new InvalidInput('A gép típusa legfeljebb 60 karakter.');
        }
        if (count($readings) > self::MAX_USERS) {
            throw new InvalidInput('Egy képben legfeljebb '.self::MAX_USERS.' fiók lehet.');
        }
        $list = [];
        foreach ($readings as $reading) {
            if (!$reading instanceof PrintCounterReading) {
                throw new InvalidInput('Egy kép fiókjai PrintCounterReading-ek.');
            }
            if (isset($list[$reading->person])) {
                throw new InvalidInput('Egy fiók kétszer szerepel a képben.');
            }
            $list[$reading->person] = $reading;
        }
        $this->readings = array_values($list);
    }

    /** @return array<string,mixed> the message's `data` (the integration contract's `print-counters/schema-1.0.json`) */
    public function data(): array
    {
        return ['device' => $this->device] + ($this->model === '' ? [] : ['model' => $this->model])
            + ['snapshot' => $this->full ? 'full' : 'partial', 'unit' => self::UNIT]
            + ($this->day === null ? [] : ['day' => $this->day->format('Y-m-d')])
            + ['users' => array_map(static fn (PrintCounterReading $r): array => $r->data(), $this->readings)];
    }
}
